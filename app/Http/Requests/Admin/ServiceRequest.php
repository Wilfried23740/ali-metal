<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ImageRules;

class ServiceRequest extends AdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:300'],
            'description' => ['required', 'string', 'max:10000'],
            'works' => ['nullable', 'string', 'max:3000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['required', 'boolean'],
            'image' => ['nullable', ...ImageRules::upload()],
            'image_alt' => ['nullable', 'string', 'max:200'],
            'remove_image' => ['boolean'],
        ] + $this->seoRules();
    }

    /** @return array<string, mixed> Champs du modèle, sans l'image. */
    public function fields(): array
    {
        // Un type de travaux par ligne.
        $works = array_values(array_filter(array_map(trim(...), preg_split('/\R/u', $this->validated('works') ?? ''))));

        return ['works' => $works] + $this->safe()->except(['image', 'remove_image', 'works']);
    }
}
