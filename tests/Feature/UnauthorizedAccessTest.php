<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnauthorizedAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_resource_requires_sanctum_token(): void
    {
        $this->getJson('/api/user')->assertUnauthorized();
        $this->postJson('/api/orders', [])->assertUnauthorized();
    }
}
