<?php

namespace App\Policies;

use App\Models\Sale;
use App\Models\User;

class SalePolicy
{
    /** Pemilik melihat semua transaksi; kasir hanya transaksi yang ia catat sendiri. */
    public function view(User $user, Sale $sale): bool
    {
        return $user->isOwner() || $sale->user_id === $user->id;
    }
}
