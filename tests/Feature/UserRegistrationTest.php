<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test Customer',
            'email' => 'customer@example.test',
            'password' => 'TestPassword123!',
            'password_confirmation' => 'TestPassword123!',
            'phone' => '555555555',
            'is_admin' => true,
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['message', 'data', 'token'])
            ->assertJsonMissing(['password' => 'TestPassword123!']);

        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.test',
            'is_admin' => false,
        ]);
    }
}
