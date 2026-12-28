<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductCategoryRequest;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => ProductCategory::query()->ordered()->withCount('products')->get()]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new ProductCategory(['is_published' => true, 'sort_order' => ProductCategory::query()->max('sort_order') + 1])]);
    }

    public function store(ProductCategoryRequest $request): RedirectResponse
    {
        ProductCategory::create($request->validated());

        return redirect()->route('admin.categories.index')->with('status', 'La famille est créée.');
    }

    public function edit(ProductCategory $category): View
    {
        return view('admin.categories.form', ['category' => $category]);
    }

    public function update(ProductCategoryRequest $request, ProductCategory $category): RedirectResponse
    {
        // Une famille modifiée devient réelle : le retrait de la démonstration ne l'effacera pas.
        $category->update(['is_demo' => false] + $request->validated());

        return redirect()->route('admin.categories.index')->with('status', 'La famille est enregistrée.');
    }

    public function destroy(ProductCategory $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Cette famille contient des articles. Déplacez-les ou supprimez-les d\'abord.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'La famille est supprimée.');
    }
}
