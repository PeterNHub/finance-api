<?php

namespace App\Services;

use App\Models\Account;
use App\Models\User;

class AccountService
{
    /**
     * Create a new account for the given user.
     */
    public function createForUser(User $user, array $data): Account
    {
        return $user->accounts()->create([
            'name'     => $data['name'] ?? 'Default Account',
            'currency' => strtoupper($data['currency']),
            'balance'  => 0,
        ]);
    }
}
