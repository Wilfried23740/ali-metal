<?php

namespace App\Http\Requests\Admin;

use App\Enums\Availability;
use App\Enums\PriceType;
use App\Enums\ProductUnit;
use App\Http\Requests\Admin\Concerns\ImageRules;
use Illuminate\Validation\Rule;

class ProductRequest extends AdminRequest
{
    public const MAX_PRICE = 100_000_000;

    public function rules(): array
    {
        return [
            'product_category_id' => ['required', 'integer', Rule::exists('product_categories', 'id')],
            'name' => ['required', 'string', 'max:120'],
            'reference' => ['nullable', 'string', 'max:60'],
            'summary' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'unit' => ['required', Rule::enum(ProductUnit::class)],
            'price_type' => ['required', Rule::enum(PriceType::class)],
            'price' => ['nullable', 'required_unless:price_type,on_request', 'integer', 'min:1', 'max:'.self::MAX_PRICE],
            'availability' => ['required', Rule::enum(Availability::class)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_demo' => ['required', 'boolean'],
            'is_featured' => ['required', 'boolean'],
            'is_published' => ['required', 'boolean'],
            'services' => ['nullable', 'array'],
            'services.*' => ['integer', Rule::exists('services', 'id')],
            'image' => ['nullable', ...ImageRules::upload()],
            'image_alt' => ['nullable', 'string', 'max:200'],
            'remove_image' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return ['price.required_unless' => 'Indiquez un prix, ou choisissez « Prix sur demande ».'];
    }

    /** @return array<string, mixed> Champs du modèle, sans l'image ni les prestations. */
    public function fields(): array
    {
        return $this->safe()->except(['image', 'remove_image', 'services']);
    }
}
