<?php

namespace App\Policies;

use App\Models\Ulasan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class UlasanPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Berita $berita): bool
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->exists;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Ulasan $ulasan): bool
    {
        return $user->id === $ulasan->user_id || $user->is_admin;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Ulasan $ulasan): bool
    {
        //return $user->isadmin || $user->id === $ulasan->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Ulasan $ulasan): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Ulasan $ulasan): bool
    {
        return false;
    }
}
