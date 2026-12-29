<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $products = Product::published()->where('is_demo', false)->ordered()->get();
        $pages = ['home', 'about', 'services.index', ...($products->isEmpty() ? [] : ['products.index']), 'projects.index', 'quote'];

        $urls = collect($pages)->map(fn (string $name) => ['loc' => route($name)])
            ->concat(Service::published()->ordered()->get()->map(fn (Service $s) => ['loc' => route('services.show', $s->slug), 'lastmod' => $s->updated_at->toAtomString()]))
            ->concat($products->map(fn (Product $p) => ['loc' => route('products.show', $p->slug), 'lastmod' => $p->updated_at->toAtomString()]))
            // Les réalisations et les articles de démonstration ne sont pas proposées aux moteurs de recherche.
            ->concat(Project::published()->where('is_demo', false)->latestFirst()->get()->map(fn (Project $p) => ['loc' => route('projects.show', $p->slug), 'lastmod' => $p->updated_at->toAtomString()]));

        return response()->view('public.sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $lines = match (true) {
            ! app()->isProduction() => ['User-agent: *', 'Disallow: /'],
            // Les pages restent lisibles : un moteur doit pouvoir y lire l'interdiction de les afficher.
            config('app.search_hidden') => ['User-agent: *', 'Disallow: /admin'],
            default => ['User-agent: *', 'Disallow: /admin', '', 'Sitemap: '.route('sitemap')],
        };

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain');
    }
}
