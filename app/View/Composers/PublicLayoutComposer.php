<?php

namespace App\View\Composers;

use App\Models\Product;
use App\Models\Service;
use App\Services\MaterialList;
use App\Services\SettingsRepository;
use App\Support\WhatsAppLink;
use Illuminate\View\View;

/** Fournit au gabarit public les informations communes à toutes les pages. */
class PublicLayoutComposer
{
    public function __construct(private readonly SettingsRepository $settings, private readonly MaterialList $list) {}

    public function compose(View $view): void
    {
        $company = $this->settings->all();

        $view->with([
            'company' => $company,
            'footerServices' => Service::published()->ordered()->get(['id', 'name', 'slug']),
            // Le catalogue n'apparaît dans les menus que s'il contient des articles.
            'shop' => Product::published()->exists(),
            'listCount' => $this->list->count(),
            'whatsapp' => WhatsAppLink::for($company['whatsapp'], "Bonjour {$company['name']}, j'ai un projet à vous présenter."),
        ]);
    }
}
