<?php

namespace App\Services;

use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/** Enregistre une demande de devis et sa pièce jointe, stockée sur le disque privé, puis prévient l'entreprise. */
class QuoteSubmission
{
    public function __construct(private readonly QuoteAlert $alert) {}

    /**
     * @param  array<string, mixed>  $data  Données validées.
     * @param  list<array<string, mixed>>|null  $items  Articles de « Ma liste ».
     */
    public function submit(array $data, ?UploadedFile $attachment = null, ?array $items = null): QuoteRequest
    {
        $quote = new QuoteRequest($data);
        $quote->service_name = isset($data['service_id']) ? Service::query()->whereKey($data['service_id'])->value('name') : null;
        $quote->items = $items;

        if ($attachment) {
            // Nom aléatoire et extension déduite du contenu : le nom d'origine sert seulement à l'affichage.
            $quote->attachment_path = $attachment->store('quotes', 'local');
            $quote->attachment_name = Str::limit(basename(mb_scrub($attachment->getClientOriginalName(), 'UTF-8')), 180, '');
            $quote->attachment_mime = $attachment->getMimeType();
            $quote->attachment_size = $attachment->getSize();
        }

        try {
            $quote->save();
        } catch (Throwable $e) {
            if ($quote->attachment_path) {
                Storage::disk('local')->delete($quote->attachment_path);
            }

            throw $e;
        }

        $this->alert->newQuote($quote);

        return $quote;
    }
}
