<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function delete(User $user, User $account): bool
    {
        return $user->is($account);
    }
}
