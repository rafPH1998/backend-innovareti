<?php

namespace App\Policies;

use App\Models\Reimbursement;
use App\Models\User;

class ReimbursementPolicy
{
    public function viewAny(User $user) {
        return $user->isManager();
    }

    public function approve(User $user) {
        return $user->isManager();
    }

    public function view(User $user, Reimbursement $reimbursement) {
        return $user->isManager() || $user->id === $reimbursement->user_id;
    }
}
