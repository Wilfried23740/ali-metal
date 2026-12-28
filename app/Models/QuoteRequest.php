<?php

namespace App\Models;

use App\Enums\QuoteStatus;
use Database\Factories\QuoteRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Le statut et la pièce jointe sont exclus de l'affectation de masse. */
#[Fillable(['service_id', 'service_name', 'full_name', 'phone', 'email', 'city', 'description'])]
class QuoteRequest extends Model
{
    /** @use HasFactory<QuoteRequestFactory> */
    use HasFactory;

    protected $attributes = ['status' => 'new'];

    protected static function booted(): void
    {
        static::creating(function (self $quote): void {
            do {
                $reference = 'AM-'.Str::upper(Str::random(8));
            } while (static::query()->where('reference', $reference)->exists());

            $quote->reference = $reference;
        });

        static::deleted(function (self $quote): void {
            if ($path = $quote->attachment_path) {
                DB::afterCommit(fn () => Storage::disk('local')->delete($path));
            }
        });
    }

    protected function casts(): array
    {
        return ['status' => QuoteStatus::class, 'items' => 'array'];
    }

    /** Objet de la demande, pour les listes de l'administration. */
    public function subject(): string
    {
        return $this->items ? 'Liste de matériaux' : ($this->service_name ?? 'Prestation non précisée');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
