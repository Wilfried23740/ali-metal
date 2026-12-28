<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SavesImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    use SavesImage;

    public function index(Request $request): View
    {
        $family = $request->integer('famille') ?: null;
        $search = is_string($request->query('q')) ? mb_substr(trim($request->query('q')), 0, 80) : '';

        return view('admin.products.index', [
            'family' => $family,
            'search' => $search,
            'categories' => ProductCategory::query()->ordered()->pluck('name', 'id'),
            'products' => Product::query()->with('category')
                ->when($family, fn (Builder $query) => $query->where('product_category_id', $family))
                ->when($search !== '', fn (Builder $query) => $query->search($search))
                ->orderBy(ProductCategory::select('sort_order')->whereColumn('product_categories.id', 'products.product_category_id'))->ordered()
                ->paginate(50)->withQueryString(),
        ]);
    }

    /** Mise à jour rapide : tous les prix affichés dans la liste, en un seul envoi. */
    public function prices(Request $request): RedirectResponse
    {
        $prices = $request->validate([
            'prices' => ['required', 'array', 'max:50'],
            'prices.*' => ['required', 'integer', 'min:1', 'max:'.ProductRequest::MAX_PRICE],
        ], ['prices.*' => 'Un prix n\'est pas valide : indiquez un montant en FCFA, sans espace ni virgule.'])['prices'];

        $changed = DB::transaction(fn () => Product::query()->whereKey(array_keys($prices))->whereNotNull('price')->get()
            ->filter(fn (Product $product) => $product->price !== (int) $prices[$product->id])
            ->each(fn (Product $product) => $product->update(['price' => (int) $prices[$product->id]]))->count());

        return back()->with('status', $changed ? "Prix modifiés : $changed." : 'Aucun prix n\'a changé.');
    }

    public function create(): View
    {
        return $this->form(new Product(['unit' => 'piece', 'price_type' => 'fixed', 'availability' => 'in_stock', 'sort_order' => 0]));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $this->save(new Product, $request);

        return redirect()->route('admin.products.index')->with('status', 'L\'article est créé.');
    }

    public function edit(Product $product): View
    {
        return $this->form($product);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $this->save($product, $request);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Les modifications sont enregistrées.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'L\'article est supprimé.');
    }

    private function save(Product $product, ProductRequest $request): void
    {
        DB::transaction(function () use ($product, $request): void {
            $this->saveWithImage($product, $request->fields(), $request, 'products');
            $product->services()->sync($request->validated('services') ?? []);
        });
    }

    private function form(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => ProductCategory::query()->ordered()->pluck('name', 'id'),
            'services' => Service::query()->ordered()->pluck('name', 'id'),
            'linked' => $product->exists ? $product->services()->pluck('services.id')->all() : [],
        ]);
    }
}
