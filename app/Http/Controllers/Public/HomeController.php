<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Services\SettingsRepository;
use App\Support\WhatsAppLink;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(SettingsRepository $settings): View
    {
        $company = $settings->all();

        return view('public.home', [
            'company' => $company,
            'whatsapp' => WhatsAppLink::for($company['whatsapp'], "Bonjour {$company['name']}, j'ai un projet à vous présenter."),
            'services' => Service::published()->ordered()->get(),
            // Les réalisations mises en avant d'abord, complétées par les plus récentes.
            'projects' => Project::published()->with(['cover', 'service'])->orderByDesc('is_featured')->latestFirst()->limit(3)->get(),
            'products' => Product::published()->orderByDesc('is_featured')->ordered()->limit(4)->get(),
        ]);
    }
}
