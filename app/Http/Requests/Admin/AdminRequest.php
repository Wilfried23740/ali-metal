<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

abstract class AdminRequest extends FormRequest
{
    /** Les policies sont déjà appliquées par les routes ; second contrôle en cas d'oubli. */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom', 'title' => 'titre', 'summary' => 'résumé', 'description' => 'description', 'works' => 'types de travaux',
            'image' => 'image', 'image_alt' => 'description de l\'image', 'sort_order' => 'ordre d\'affichage', 'service_id' => 'prestation',
            'location' => 'lieu', 'completed_on' => 'date', 'photos' => 'photos', 'photos.*' => 'photo', 'seo_title' => 'titre pour Google',
            'seo_description' => 'description pour Google', 'product_category_id' => 'famille', 'reference' => 'référence', 'unit' => 'unité de vente',
            'price' => 'prix', 'price_type' => 'type de prix', 'availability' => 'disponibilité', 'status' => 'statut', 'prices.*' => 'prix',
        ];
    }

    protected function seoRules(): array
    {
        return ['seo_title' => ['nullable', 'string', 'max:70'], 'seo_description' => ['nullable', 'string', 'max:170']];
    }
}
