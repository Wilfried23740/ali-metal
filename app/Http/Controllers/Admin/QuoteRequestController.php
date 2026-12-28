<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QuoteStatus;
use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Support\WhatsAppLink;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QuoteRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = is_string($request->query('statut')) ? QuoteStatus::tryFrom($request->query('statut')) : null;
        $search = is_string($request->query('q')) ? mb_substr(trim($request->query('q')), 0, 80) : '';

        return view('admin.quotes.index', [
            'status' => $status,
            'search' => $search,
            'counts' => QuoteRequest::query()->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'quotes' => QuoteRequest::query()
                ->when($status, fn (Builder $query) => $query->where('status', $status))
                ->when($search !== '', fn (Builder $query) => $query->whereAny(['reference', 'full_name', 'phone', 'city'], 'like', '%'.addcslashes($search, '\\%_').'%'))
                ->latest()->latest('id')->paginate(20)->withQueryString(),
        ]);
    }

    public function show(QuoteRequest $quote): View
    {
        return view('admin.quotes.show', [
            'quote' => $quote,
            'whatsapp' => WhatsAppLink::for($quote->phone, "Bonjour, nous avons bien reçu votre demande $quote->reference."),
        ]);
    }

    public function update(Request $request, QuoteRequest $quote): RedirectResponse
    {
        $quote->status = $request->validate(['status' => ['required', Rule::enum(QuoteStatus::class)]])['status'];
        $quote->save();

        return back()->with('status', 'Le statut est enregistré.');
    }

    /** Toujours en téléchargement : le navigateur n'ouvre jamais le fichier d'un visiteur. */
    public function attachment(QuoteRequest $quote): StreamedResponse
    {
        abort_unless($quote->attachment_path && Storage::disk('local')->exists($quote->attachment_path), 404);

        $extension = pathinfo($quote->attachment_path, PATHINFO_EXTENSION);

        return Storage::disk('local')->download($quote->attachment_path, "$quote->reference.$extension");
    }

    public function destroy(QuoteRequest $quote): RedirectResponse
    {
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('status', 'La demande et sa pièce jointe sont supprimées.');
    }
}
