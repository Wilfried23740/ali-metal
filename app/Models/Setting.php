<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/** À lire et écrire par SettingsRepository, qui gère le cache et les clés autorisées. */
#[Fillable(['key', 'value'])]
class Setting extends Model {}
