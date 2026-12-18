<?php

namespace App\Policies;

use App\Models\Donor;
use App\Models\User;

class DonorPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Donor $donor): bool
    {
        return true;
    }

    /**
     * Satu akun hanya boleh memiliki satu profil pendonor.
     */
    public function create(User $user): bool
    {
        return ! $user->donor()->exists();
    }

    public function update(User $user, Donor $donor): bool
    {
        return $user->isAdmin() || $donor->user_id === $user->id;
    }

    public function delete(User $user, Donor $donor): bool
    {
        return $user->isAdmin() || $donor->user_id === $user->id;
    }
}
