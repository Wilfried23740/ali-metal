<?php

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\MaterialListController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\ProductController;
use App\Http\Controllers\Public\ProjectController;
use App\Http\Controllers\Public\QuoteRequestController;
use App\Http\Controllers\Public\ServiceController;
use App\Http\Controllers\Public\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/a-propos', [PageController::class, 'about'])->name('about');
Route::get('/mentions-legales', [PageController::class, 'legal'])->name('legal');
Route::get('/prestations', [ServiceController::class, 'index'])->name('services.index');
Route::get('/prestations/{slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/realisations', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/realisations/{slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/materiaux', [ProductController::class, 'index'])->name('products.index');
Route::get('/materiaux/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/ma-liste', [MaterialListController::class, 'show'])->name('list.show');
Route::post('/ma-liste', [MaterialListController::class, 'send'])->middleware('throttle:quotes')->name('list.send');
Route::patch('/ma-liste', [MaterialListController::class, 'update'])->name('list.update');
Route::post('/ma-liste/{slug}', [MaterialListController::class, 'add'])->name('list.add');
Route::delete('/ma-liste/{slug}', [MaterialListController::class, 'remove'])->name('list.remove');
Route::get('/demander-un-devis', [QuoteRequestController::class, 'create'])->name('quote');
Route::post('/demander-un-devis', [QuoteRequestController::class, 'store'])->middleware('throttle:quotes')->name('quote.store');
Route::permanentRedirect('/contact', '/demander-un-devis');
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots']);

// Planche de style : outil de travail, jamais exposé en production.
if (app()->environment('local', 'testing')) {
    Route::view('/_design', 'design.public');
    Route::view('/_design/admin', 'design.admin');
    Route::view('/_design/connexion', 'design.auth');
}
