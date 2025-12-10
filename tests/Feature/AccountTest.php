<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function testUserCanCreateAccount(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user);

        $response = $this->postJson('/api/accounts', [
            'name' => 'Main Wallet',
            'currency' => 'EGP',
        ]);

        $response
            ->assertCreated()
            ->assertJsonFragment([
                'name' => 'Main Wallet',
                'currency' => 'EGP',
                'balance' => 0,
            ]);

        $this->assertDatabaseHas('accounts', [
            'user_id' => $user->id,
            'name' => 'Main Wallet',
            'currency' => 'EGP',
        ]);
    }

    public function testUserSeesOnlyTheirOwnAccounts(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $accountA1 = Account::factory()->create([
            'user_id' => $userA->id,
            'name' => 'A1',
        ]);

        $accountB1 = Account::factory()->create([
            'user_id' => $userB->id,
            'name' => 'B1',
        ]);

        Passport::actingAs($userA);

        $response = $this->getJson('/api/accounts');

        $response
            ->assertOk()
            ->assertJsonFragment(['name' => $accountA1->name])
            ->assertJsonMissing(['name' => $accountB1->name]);
    }

    public function testUserCannotViewAnotherUsersAccount(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $foreignAccount = Account::factory()->create([
            'user_id' => $userB->id,
        ]);

        Passport::actingAs($userA);

        $response = $this->getJson('/api/accounts/' . $foreignAccount->id);

        $response->assertForbidden();
    }
}
