<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\ImageRules;
use App\Support\WhatsAppLink;
use Closure;

class SettingsRequest extends AdminRequest
{
    public const SOCIALS = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'linkedin' => 'LinkedIn'];

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'slogan' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:300'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[\d\s().\-]{8,}$/'],
            'whatsapp' => ['nullable', 'string', 'max:30', function (string $attribute, mixed $value, Closure $fail): void {
                if (! is_string($value) || ! WhatsAppLink::for($value)) {
                    $fail('Indiquez un numéro WhatsApp complet, par exemple avec l\'indicatif 237.');
                }
            }],
            'email' => ['nullable', 'string', 'email', 'max:190'],
            'alert_email' => ['nullable', 'string', 'email', 'max:190'],
            'address' => ['nullable', 'string', 'max:200'],
            'city' => ['nullable', 'string', 'max:120'],
            'area' => ['nullable', 'string', 'max:200'],
            'about' => ['nullable', 'string', 'max:10000'],
            'footer_text' => ['nullable', 'string', 'max:300'],
            'legal_notice' => ['nullable', 'string', 'max:10000'],
            'logo_file' => ['nullable', ...ImageRules::upload(100)],
            'remove_logo' => ['boolean'],
            'hero_file' => ['nullable', ...ImageRules::upload(1200)],
            'remove_hero' => ['boolean'],
            'hero_image_alt' => ['nullable', 'string', 'max:200'],
        ] + array_fill_keys(array_keys(self::SOCIALS), ['nullable', 'string', 'url:http,https', 'max:255']);
    }

    public function attributes(): array
    {
        return ['name' => 'nom de l\'entreprise', 'phone' => 'téléphone', 'alert_email' => 'email d\'alerte', 'logo_file' => 'logo', 'hero_file' => 'photo d\'accueil', 'about' => 'présentation'] + self::SOCIALS + parent::attributes();
    }

    public function messages(): array
    {
        return ['phone.regex' => 'Indiquez un numéro de téléphone valide, avec au moins 8 chiffres.'];
    }
}
