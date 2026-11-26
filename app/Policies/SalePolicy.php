<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Sale $sale): bool
    {
        return $user->is_active;
    }

    public function cancel(User $user, Sale $sale): bool
    {
        return $sale->status !== Sale::STATUS_CANCELLED
            && ($user->isAdmin() || $sale->user_id === $user->id);
    }
}
