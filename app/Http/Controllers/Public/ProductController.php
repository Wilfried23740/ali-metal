<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\MaterialList;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const PER_PAGE = 24;

    public function index(Request $request): View
    {
        [$slug, $search] = [$request->query('famille'), $request->query('q')];
        abort_if(is_array($slug) || is_array($search), 404);
        $search = Str::limit(trim((string) $search), 80, '');
        $current = blank($slug) ? null : ProductCategory::published()->where('slug', $slug)->firstOrFail();

        return view('public.products.index', [
            'current' => $current,
            'search' => $search,
            'categories' => ProductCategory::published()->ordered()->whereHas('products', fn (Builder $query) => $query->where('is_published', true))->get(),
            'products' => Product::published()
                ->when($current, fn (Builder $query) => $query->whereBelongsTo($current, 'category'))
                ->when($search !== '', fn (Builder $query) => $query->search($search))
                ->orderBy(ProductCategory::select('sort_order')->whereColumn('product_categories.id', 'products.product_category_id'))->ordered()
                ->paginate(self::PER_PAGE)->withQueryString(),
        ]);
    }

    public function show(string $slug, MaterialList $list): View
    {
        $product = Product::published()
            ->with(['category', 'services' => fn ($query) => $query->where('is_published', true)->orderBy('sort_order')])
            ->where('slug', $slug)->firstOrFail();

        return view('public.products.show', [
            'product' => $product,
            'quantity' => $list->quantity($product),
            'similar' => Product::published()->whereBelongsTo($product->category, 'category')->whereKeyNot($product->id)->ordered()->limit(4)->get(),
        ]);
    }
}
