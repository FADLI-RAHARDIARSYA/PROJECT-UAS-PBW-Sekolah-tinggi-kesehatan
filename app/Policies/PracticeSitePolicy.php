<?php

namespace App\Policies;

use App\Models\PracticeSite;
use App\Models\User;

class PracticeSitePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, PracticeSite $practiceSite): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, PracticeSite $practiceSite): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, PracticeSite $practiceSite): bool
    {
        return $user->isAdmin();
    }
}
