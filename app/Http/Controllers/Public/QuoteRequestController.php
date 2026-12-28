<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreQuoteRequest;
use App\Models\Service;
use App\Services\QuoteSubmission;
use App\Services\SettingsRepository;
use App\Support\WhatsAppLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class QuoteRequestController extends Controller
{
    public function create(Request $request, SettingsRepository $settings): View
    {
        $company = $settings->all();
        $services = Service::published()->ordered()->get(['id', 'name', 'slug']);

        return view('public.contact', [
            'company' => $company,
            'whatsapp' => WhatsAppLink::for($company['whatsapp']),
            'services' => $services,
            'selected' => $services->firstWhere('slug', $request->query('prestation'))?->id,
            // Conservé après une erreur : l'heure d'ouverture est celle du premier affichage.
            'startedAt' => is_string($old = $request->old('started_at')) ? $old : Crypt::encryptString((string) now()->timestamp),
        ]);
    }

    public function store(StoreQuoteRequest $request, QuoteSubmission $submission): RedirectResponse
    {
        // Un robot reçoit la même réponse qu'un visiteur, sans que rien ne soit enregistré.
        $reference = $request->isTrapped()
            ? null
            : $submission->submit($request->safe()->except('attachment'), $request->file('attachment'))->reference;

        return redirect()->route('contact')->withFragment('devis')->with('quote_sent', $reference ?? true);
    }
}
