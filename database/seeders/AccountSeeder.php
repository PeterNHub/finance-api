<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\User;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user === null) {
            return;
        }

        Account::create([
            'user_id'  => $user->id,
            'name'     => 'Main Account',
            'currency' => 'EGP',
            'balance'  => 1000.00,
        ]);
    }
}
