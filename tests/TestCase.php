<?php

namespace Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // If you use a separate test connection:
        // config(['database.default' => 'mysql_test']);

        $this->seedPassportPersonalAccessClient();
    }

    protected function seedPassportPersonalAccessClient(): void
    {
        // If clients already exist (second test in same process), skip
        if (DB::table('oauth_personal_access_clients')->exists()) {
            return;
        }

        $now = now();

        // Insert a fake personal access client
        $clientId = DB::table('oauth_clients')->insertGetId([
            'user_id'               => null,
            'name'                  => 'Test Personal Access Client',
            'secret'                => Str::random(40),
            'provider'              => 'users',
            'redirect'              => 'http://localhost',
            'personal_access_client' => true,
            'password_client'       => false,
            'revoked'               => false,
            'created_at'            => $now,
            'updated_at'            => $now,
        ]);

        DB::table('oauth_personal_access_clients')->insert([
            'client_id'  => $clientId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
