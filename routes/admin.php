<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectImageController;
use App\Http\Controllers\Admin\QuoteRequestController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('prestations', ServiceController::class)->parameters(['prestations' => 'service'])->names('services')
        ->except('show')->middleware('can:viewAny,'.Service::class);

    Route::middleware('can:viewAny,'.Project::class)->group(function (): void {
        Route::resource('realisations', ProjectController::class)->parameters(['realisations' => 'project'])->names('projects')->except('show');
        Route::prefix('realisations/{project}/photos/{image:id}')->name('projects.images.')->scopeBindings()->group(function (): void {
            Route::patch('/', [ProjectImageController::class, 'update'])->name('update');
            Route::patch('ordre', [ProjectImageController::class, 'move'])->name('move');
            Route::delete('/', [ProjectImageController::class, 'destroy'])->name('destroy');
        });
    });

    Route::middleware('can:viewAny,'.Product::class)->group(function (): void {
        Route::patch('articles/prix', [ProductController::class, 'prices'])->name('products.prices');
        Route::resource('articles', ProductController::class)->parameters(['articles' => 'product'])->names('products')->except('show');
    });
    Route::resource('familles', ProductCategoryController::class)->parameters(['familles' => 'category'])->names('categories')
        ->except('show')->middleware('can:viewAny,'.ProductCategory::class);

    Route::middleware('can:viewAny,'.QuoteRequest::class)->group(function (): void {
        Route::resource('demandes', QuoteRequestController::class)->parameters(['demandes' => 'quote'])->names('quotes')->only(['index', 'show', 'update', 'destroy']);
        Route::get('demandes/{quote}/fichier', [QuoteRequestController::class, 'attachment'])->name('quotes.attachment');
    });

    Route::get('parametres', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('parametres', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('parametres/essai-alerte', [SettingsController::class, 'testAlert'])->middleware('throttle:5,1')->name('settings.test-alert');
    Route::delete('parametres/exemples', [SettingsController::class, 'removeDemo'])->name('settings.remove-demo');

    Route::get('compte', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('compte', [AccountController::class, 'update'])->name('account.update');
});
