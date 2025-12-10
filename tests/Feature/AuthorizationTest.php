<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function testUserCannotAccessOtherUsersAccount(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $account = Account::factory()->create([
            'user_id' => $owner->id,
        ]);

        Passport::actingAs($other);

        $response = $this->getJson("/api/accounts/{$account->id}");

        $response->assertStatus(403);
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
        ]);

        $response->assertStatus(422);
    }
}
