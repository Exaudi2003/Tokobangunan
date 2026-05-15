<?php

namespace App\Policies;

use App\Models\Cart;
use App\Models\User;

class CartPolicy
{
    public function view(User $user): bool
    {
        return !$user->isAdmin();
    }

    public function create(User $user): bool
    {
        return !$user->isAdmin();
    }

    public function delete(User $user, Cart $cart): bool
    {
        return $cart->user_id === $user->id;
    }
}
