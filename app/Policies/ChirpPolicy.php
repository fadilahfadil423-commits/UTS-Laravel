<?php

namespace App\Policies;

use App\Models\Chirp;
use App\Models\User;

class ChirpPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view a model.
     */
    public function view(User $user, Chirp $chirp): bool
    {
        return true;
    }

    /**
     * Determine whether user can create chirps.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only owner can update.
     */
    public function update(User $user, Chirp $chirp): bool
    {
        return $chirp->user->is($user);
    }

    /**
     * Only owner can delete.
     */
    public function delete(User $user, Chirp $chirp): bool
    {
        return $chirp->user->is($user);
    }

    public function restore(User $user, Chirp $chirp): bool
    {
        return false;
    }

    public function forceDelete(User $user, Chirp $chirp): bool
    {
        return false;
    }
}