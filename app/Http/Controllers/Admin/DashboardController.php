<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QuoteStatus;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Project;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Services\DemoContent;
use App\Services\SettingsRepository;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(SettingsRepository $settings, DemoContent $demo): View
    {
        $company = $settings->all();

        return view('admin.dashboard', [
            'stats' => [
                'Demandes à traiter' => [QuoteRequest::query()->where('status', QuoteStatus::New)->count(), route('admin.quotes.index', ['statut' => 'new'])],
                'Demandes reçues' => [QuoteRequest::query()->count(), route('admin.quotes.index')],
                'Réalisations publiées' => [Project::published()->count(), route('admin.projects.index')],
                'Prestations' => [Service::query()->count(), route('admin.services.index')],
                'Articles publiés' => [Product::published()->count(), route('admin.products.index')],
            ],
            'missing' => array_keys(array_filter(['téléphone' => ! $company['phone'], 'WhatsApp' => ! $company['whatsapp'], 'email' => ! $company['email'], 'adresse' => ! $company['address'], 'mentions légales' => ! $company['legal_notice']])),
            'hasDemo' => $demo->exists(),
            'quotes' => QuoteRequest::query()->latest()->latest('id')->limit(5)->get(),
            'projects' => Project::query()->with(['cover', 'service'])->latest()->latest('id')->limit(4)->get(),
        ]);
    }
}
