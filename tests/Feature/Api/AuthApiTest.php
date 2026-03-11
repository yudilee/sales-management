<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // Ensure a user exists for testing
        // We create a new one to avoid messing with 'supervisor'
    }

    public function test_api_login_successful()
    {
        $password = Str::random(12);
        $username = Str::random(8);
        $user = User::create([
            'username' => $username, // Max 10 chars
            'employeeid' => 'APIUSER',
            'firstname' => 'Test',
            'lastname' => 'User',
            'emailname' => 'test@example.com',
            'mpaswrd' => Hash::make($password),
            'password' => Hash::make($password), // Required by DB
            'mlevel' => 1,
            'category' => 1,
            'id_brc' => 1,
            'creby' => 'system',
            'cretime' => now(),
            'modby' => 'system',
            'modtime' => now(),
            'ccempl' => 'AP',
            'ntipe' => 0,
        ]);

        $response = $this->postJson('/api/login', [
            'username' => $username,
            'password' => $password,
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['token', 'user']);
    }

    public function test_api_login_failed_invalid_credentials()
    {
        $response = $this->postJson('/api/login', [
            'username' => Str::random(8),
            'password' => Str::random(12),
        ]);

        $response->assertStatus(422); // ValidationException throws 422
    }

    public function test_api_logout_successful()
    {
        $password = Str::random(12);
        $user = User::create([
            'username' => 'logoutuser', // Max 10 chars
            'employeeid' => 'LOGOUT',
            'firstname' => 'Logout',
            'mpaswrd' => Hash::make($password),
            'password' => Hash::make($password),
            'mlevel' => 1,
            'category' => 1,
            'id_brc' => 1,
            'creby' => 'system',
            'cretime' => now(),
            'modby' => 'system',
            'modtime' => now(),
            'ccempl' => 'LO',
            'ntipe' => 0,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/logout');

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Logged out successfully']);
        
        $this->assertCount(0, $user->tokens);
    }

    public function test_api_user_details()
    {
        $password = Str::random(12);
        $user = User::create([
            'username' => 'detailuser', // Max 10 chars
            'employeeid' => 'DETAIL',
            'firstname' => 'Detail',
            'mpaswrd' => Hash::make($password),
            'password' => Hash::make($password),
            'mlevel' => 1,
            'category' => 1,
            'id_brc' => 1,
            'creby' => 'system',
            'cretime' => now(),
            'modby' => 'system',
            'modtime' => now(),
            'ccempl' => 'DE',
            'ntipe' => 0,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/user');

        $response->assertStatus(200)
                 ->assertJson(['username' => 'detailuser']);
    }
}
