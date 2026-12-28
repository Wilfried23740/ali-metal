<?php

namespace App\Http\Requests\Public;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Validator;

class StoreQuoteRequest extends FormRequest
{
    /** Un visiteur met plus de temps que cela à remplir le formulaire. */
    private const MINIMUM_SECONDS = 3;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[\d\s().\-]{8,}$/'],
            'email' => ['nullable', 'string', 'email', 'max:190'],
            'city' => ['required', 'string', 'max:120'],
            'service_id' => ['required', 'integer', Rule::exists('services', 'id')->where('is_published', true)],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            // Contrôle le type réel du contenu, l'extension annoncée et le poids.
            'attachment' => ['nullable', File::types(['jpg', 'jpeg', 'png', 'webp', 'pdf'])->max('5mb'), 'extensions:jpg,jpeg,png,webp,pdf'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isEmpty() && ! $this->isTrapped() && ! $this->tookEnoughTime()) {
                $validator->errors()->add('form', "L'envoi a été trop rapide. Vérifiez vos informations, puis envoyez à nouveau.");
            }
        }];
    }

    public function attributes(): array
    {
        return [
            'full_name' => 'nom complet',
            'phone' => 'téléphone',
            'city' => 'ville',
            'service_id' => 'type de prestation',
            'description' => 'description du projet',
            'attachment' => 'photo ou document',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Indiquez un numéro de téléphone valide, avec au moins 8 chiffres.',
            'attachment.max' => 'Le fichier ne peut pas dépasser 5 Mo.',
            'attachment.uploaded' => "Le fichier n'a pas pu être envoyé. Il ne doit pas dépasser 5 Mo.",
        ];
    }

    /** Champ invisible pour un visiteur, que les robots remplissent. */
    public function isTrapped(): bool
    {
        return $this->filled('website');
    }

    private function tookEnoughTime(): bool
    {
        if (! is_string($value = $this->input('started_at'))) {
            return false;
        }

        try {
            $startedAt = (int) Crypt::decryptString($value);
        } catch (DecryptException) {
            return false;
        }

        return now()->timestamp - $startedAt >= self::MINIMUM_SECONDS;
    }

    protected function getRedirectUrl(): string
    {
        return route('contact').'#devis';
    }
}
