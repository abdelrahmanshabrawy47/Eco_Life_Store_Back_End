<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_receive_token(): void
    {
        $user = User::create([
            'email' => 'login@example.test',
            'password' => Hash::make('TestPassword123!'),
            'name' => 'Login Test',
            'phone' => '555555551',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'TestPassword123!',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['message', 'data', 'token']);
    }
}
