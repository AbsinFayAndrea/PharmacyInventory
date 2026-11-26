<?php

namespace App\Policies;

use App\Models\Batch;
use App\Models\User;

class BatchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function receive(User $user): bool
    {
        return $user->isAdmin();
    }

    public function adjust(User $user, Batch $batch): bool
    {
        return $user->isAdmin();
    }
}
