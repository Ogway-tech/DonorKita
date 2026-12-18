<?php

namespace App\Policies;

use App\Models\BloodRequest;
use App\Models\User;

class BloodRequestPolicy
{
    /**
     * Semua pengguna yang sudah login boleh melihat daftar permintaan.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Semua pengguna yang sudah login boleh melihat detail dan kontak permintaan.
     */
    public function view(User $user, BloodRequest $bloodRequest): bool
    {
        return true;
    }

    /**
     * Semua pengguna yang sudah login boleh membuat permintaan darah.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Admin dapat mengedit semua permintaan; user hanya miliknya sendiri.
     */
    public function update(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin() || $bloodRequest->user_id === $user->id;
    }

    /**
     * Admin dapat menghapus semua permintaan; user hanya miliknya sendiri.
     */
    public function delete(User $user, BloodRequest $bloodRequest): bool
    {
        return $user->isAdmin() || $bloodRequest->user_id === $user->id;
    }
}
