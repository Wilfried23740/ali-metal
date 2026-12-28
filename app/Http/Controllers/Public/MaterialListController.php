<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\SendMaterialListRequest;
use App\Models\Product;
use App\Services\MaterialList;
use App\Services\QuoteSubmission;
use App\Services\SettingsRepository;
use App\Support\WhatsAppLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

/** « Ma liste » : le visiteur prépare ses articles, puis les envoie à la boutique. Aucun paiement. */
class MaterialListController extends Controller
{
    public function show(Request $request, MaterialList $list, SettingsRepository $settings): View
    {
        $company = $settings->all();

        return view('public.products.list', [
            'list' => $list,
            'whatsappList' => $list->count() ? WhatsAppLink::for($company['whatsapp'], $list->message($company['name'])) : null,
            'startedAt' => is_string($old = $request->old('started_at')) ? $old : Crypt::encryptString((string) now()->timestamp),
        ]);
    }

    public function add(Request $request, MaterialList $list, string $slug): RedirectResponse
    {
        $product = Product::published()->where('slug', $slug)->firstOrFail();
        $quantity = $request->validate(['quantity' => $this->quantityRules()])['quantity'];
        $current = $list->quantity($product);

        if (! $current && $list->isFull()) {
            return $this->back()->with('list_notice', 'Votre liste contient déjà '.MaterialList::MAX_ITEMS.' articles. Envoyez-la avant d\'en ajouter.');
        }

        $list->set($product, $current + $quantity);

        return $this->back()->with('list_notice', "$product->name : ajouté à votre liste.");
    }

    public function update(Request $request, MaterialList $list): RedirectResponse
    {
        $quantities = $request->validate(['quantities' => ['required', 'array', 'max:'.MaterialList::MAX_ITEMS], 'quantities.*' => ['required', 'numeric', 'min:0', 'max:'.MaterialList::MAX_QUANTITY]])['quantities'];

        foreach ($list->items() as ['product' => $product]) {
            if (isset($quantities[$product->id])) {
                $list->set($product, (float) $quantities[$product->id]);
            }
        }

        return redirect()->route('list.show');
    }

    public function remove(MaterialList $list, string $slug): RedirectResponse
    {
        if ($product = Product::query()->where('slug', $slug)->first()) {
            $list->set($product, 0);
        }

        return redirect()->route('list.show');
    }

    public function send(SendMaterialListRequest $request, MaterialList $list, QuoteSubmission $submission): RedirectResponse
    {
        if (! $list->count()) {
            return redirect()->route('list.show');
        }

        $data = $request->safe()->all();
        $data['description'] ??= '';
        $reference = $request->isTrapped() ? null : $submission->submit($data, items: $list->snapshot())->reference;
        $list->clear();

        return redirect()->route('list.show')->with('quote_sent', $reference ?? true);
    }

    private function quantityRules(): array
    {
        return ['required', 'numeric', 'min:0.01', 'max:'.MaterialList::MAX_QUANTITY];
    }

    /** Retour à la page d'origine, seulement si elle appartient au site. */
    private function back(): RedirectResponse
    {
        $previous = url()->previous();

        return redirect()->to(str_starts_with($previous, url('/').'/') ? $previous : route('products.index'));
    }
}
