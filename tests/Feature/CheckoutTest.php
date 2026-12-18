<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Cart_item;
use App\Models\Categories;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_order_and_clears_cart(): void
    {
        $user = User::create([
            'name' => 'Checkout User',
            'email' => 'checkout@example.test',
            'password' => 'TestPassword123!',
            'phone' => '555555554',
        ]);
        $address = Address::create([
            'user_id' => $user->id,
            'recipient_name' => 'Test Buyer',
            'phone' => '555555555',
            'city' => 'Test City',
            'street' => 'Test Street',
            'postal_code' => '12345',
            'is_default' => true,
        ]);

        $category = Categories::create([
            'name' => 'Checkout Category',
            'slug' => 'checkout-category',
            'is_active' => true,
        ]);

        $productA = Product::create([
            'category_id' => $category->id,
            'name' => 'Checkout Product A',
            'slug' => 'checkout-product-a',
            'price' => 10.25,
            'stock' => 5,
            'is_active' => true,
        ]);
        $productB = Product::create([
            'category_id' => $category->id,
            'name' => 'Checkout Product B',
            'slug' => 'checkout-product-b',
            'price' => 20.50,
            'stock' => 5,
            'is_active' => true,
        ]);

        Cart_item::create([
            'user_id' => $user->id,
            'product_id' => $productA->id,
            'quantity' => 2,
        ]);
        Cart_item::create([
            'user_id' => $user->id,
            'product_id' => $productB->id,
            'quantity' => 1,
        ]);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/orders', [
            'address_id' => $address->id,
            'payment_method' => 'cash',
        ]);

        $response->assertCreated();
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 2);
        $this->assertDatabaseMissing('cart_items', ['user_id' => $user->id]);
        $this->assertDatabaseHas('products', ['id' => $productA->id, 'stock' => 3]);
        $this->assertDatabaseHas('products', ['id' => $productB->id, 'stock' => 4]);
    }
}
