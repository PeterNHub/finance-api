<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function testUserCanDepositToOwnAccount(): void
    {
        $user = User::factory()->create();

        $account = Account::factory()->create([
            'user_id' => $user->id,
            'balance' => 0,
        ]);

        Passport::actingAs($user);

        $response = $this->postJson("/api/accounts/{$account->id}/transactions", [
            'type' => 'deposit',
            'amount' => 200,
            'description' => 'Initial deposit',
        ]);

        $response
            ->assertCreated()
            ->assertJsonFragment([
                'type' => 'deposit',
                'amount' => 200.0,
            ]);

        $this->assertDatabaseHas('accounts', [
            'id' => $account->id,
            'balance' => 200.0,
        ]);

        $this->assertDatabaseHas('transactions', [
            'account_id' => $account->id,
            'type' => 'deposit',
            'amount' => 200.0,
        ]);
    }

    public function testUserCanWithdrawWithinBalance(): void
    {
        $user = User::factory()->create();

        $account = Account::factory()->create([
            'user_id' => $user->id,
            'balance' => 300,
        ]);

        Passport::actingAs($user);

        $response = $this->postJson("/api/accounts/{$account->id}/transactions", [
            'type' => 'withdrawal',
            'amount' => 100,
            'description' => 'Cash out',
        ]);

        $response
            ->assertCreated()
            ->assertJsonFragment([
                'type' => 'withdrawal',
                'amount' => 100.0,
            ]);

        $this->assertDatabaseHas('accounts', [
            'id' => $account->id,
            'balance' => 200.0,
        ]);

        $this->assertDatabaseHas('transactions', [
            'account_id' => $account->id,
            'type' => 'withdrawal',
            'amount' => 100.0,
        ]);
    }

    public function testUserCannotWithdrawMoreThanBalance(): void
    {
        $user = User::factory()->create();

        $account = Account::factory()->create([
            'user_id' => $user->id,
            'balance' => 100,
        ]);

        Passport::actingAs($user);

        $response = $this->postJson("/api/accounts/{$account->id}/transactions", [
            'type' => 'withdrawal',
            'amount' => 200,
            'description' => 'Overdraw attempt',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonFragment([
                'message' => 'Insufficient balance.',
            ]);

        // balance unchanged
        $this->assertDatabaseHas('accounts', [
            'id' => $account->id,
            'balance' => 100.0,
        ]);

        $this->assertDatabaseMissing('transactions', [
            'account_id' => $account->id,
            'type' => 'withdrawal',
            'amount' => 200.0,
        ]);
    }

    public function testUserCannotAccessAnotherUsersTransactions(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $foreignAccount = Account::factory()->create([
            'user_id' => $userB->id,
        ]);

        Transaction::factory()->count(2)->create([
            'account_id' => $foreignAccount->id,
        ]);

        Passport::actingAs($userA);

        $response = $this->getJson("/api/accounts/{$foreignAccount->id}/transactions");

        $response->assertForbidden();
    }
}
