<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ImageRules;
use Illuminate\Validation\Rule;

class ProjectRequest extends AdminRequest
{
    public const MAX_PHOTOS = 10;

    public function rules(): array
    {
        return [
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:10000'],
            'location' => ['nullable', 'string', 'max:120'],
            'completed_on' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'is_demo' => ['required', 'boolean'],
            'is_featured' => ['required', 'boolean'],
            'is_published' => ['required', 'boolean'],
            'photos' => ['nullable', 'array', 'max:'.self::MAX_PHOTOS],
            'photos.*' => ImageRules::upload(),
        ] + $this->seoRules();
    }

    public function messages(): array
    {
        return ['completed_on.before_or_equal' => 'La date ne peut pas être dans le futur.', 'photos.max' => 'Envoyez au plus '.self::MAX_PHOTOS.' photos à la fois.'];
    }
}
