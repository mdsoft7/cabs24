<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function manageUsers(User $user)
    {
        return $user->hasPermission('manage_users');
    }
}


