<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Règle commune : seuls les administrateurs gèrent les contenus. */
abstract class AdminPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }

    public function view(User $user, Model $model): bool
    {
        return $user->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Model $model): bool
    {
        return $user->is_admin;
    }

    public function delete(User $user, Model $model): bool
    {
        return $user->is_admin;
    }
}
