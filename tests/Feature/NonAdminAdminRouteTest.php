<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NonAdminAdminRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_non_admin_cannot_access_admin_products(): void
    {
        $user = User::create([
            'name' => 'Non Admin',
            'email' => 'non-admin@example.test',
            'password' => 'TestPassword123!',
            'phone' => '555555552',
        ]);

        $this->actingAs($user)
            ->get('/admin/products')
            ->assertForbidden();
    }
}
