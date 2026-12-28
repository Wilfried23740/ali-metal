<?php

namespace App\Http\Requests\Public;

use Illuminate\Support\Arr;

/** Mêmes coordonnées et même protection que la demande de devis, sans prestation ni fichier. */
class SendMaterialListRequest extends StoreQuoteRequest
{
    public function rules(): array
    {
        return ['description' => ['nullable', 'string', 'max:2000']] + Arr::only(parent::rules(), ['full_name', 'phone', 'email', 'city']);
    }

    public function attributes(): array
    {
        return ['description' => 'message'] + parent::attributes();
    }

    protected function getRedirectUrl(): string
    {
        return route('list.show').'#envoyer';
    }
}
