<?php

namespace App\Policies;

use App\Models\Antrian;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class AntrianPolicy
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
    public function view(User $user, Antrian $antrian): bool
    {
        return $user->id === $antrian->user_id || $user->isAdmin();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isUser();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Antrian $antrian): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Antrian $antrian): bool
    {
        return $user->id === $antrian->user_id && $antrian->canBeCanceled();
    }

    /**
     * Determine whether the user can cancel the model.
     */
    public function cancel(User $user, Antrian $antrian): bool
    {
        return $this->delete($user, $antrian);
    }

    /**
     * Determine whether the user can call the model.
     */
    public function call(User $user, Antrian $antrian): bool
    {
        return $user->isAdmin() && $antrian->isWaiting();
    }

    /**
     * Determine whether the user can complete the model.
     */
    public function complete(User $user, Antrian $antrian): bool
    {
        return $user->isAdmin() && ($antrian->isWaiting() || $antrian->isCalled());
    }
}