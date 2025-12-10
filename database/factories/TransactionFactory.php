<?php

namespace Database\Factories;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition(): array
    {
        $amount = $this->faker->randomFloat(2, 10, 50);
        $balanceBefore = $this->faker->randomFloat(2, 0, 100);
        $balanceAfter = $balanceBefore + $amount;

        return [
            'account_id' => Account::factory(),
            'type' => 'deposit', // simpler & safe for tests
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'description' => $this->faker->sentence(),
        ];
    }
}
