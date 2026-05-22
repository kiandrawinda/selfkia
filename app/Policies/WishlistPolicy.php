<?php

namespace App\Policies;

use App\Models\Wishlist;
use App\Models\User;

class WishlistPolicy
{
    public function update(User $user, Wishlist $wishlist): bool { return $user->id === $wishlist->user_id; }
    public function delete(User $user, Wishlist $wishlist): bool { return $user->id === $wishlist->user_id; }
}