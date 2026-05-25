<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * El dueño del producto puede modificarlo/eliminarlo/cambiar su estado.
     * Los admins nunca llegan aquí (solo usan la Policy desde PublishController).
     */
    public function modify(User $user, Product $product): bool
    {
        return $product->user_id === $user->id;
    }
}
