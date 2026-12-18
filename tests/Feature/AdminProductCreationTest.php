<?php

namespace Tests\Feature;

use App\Models\Categories;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_product_through_blade_dashboard(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'TestPassword123!',
            'phone' => '555555553',
        ]);
        $admin->is_admin = true;
        $admin->save();
        $category = Categories::create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Test Product',
            'price' => 25.50,
            'stock' => 10,
            'material' => 'bamboo',
            'eco_score' => 90,
            'is_active' => true,
            'image' => UploadedFile::fake()->create('test-product.png', 10, 'image/png'),
        ]);

        $response->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'stock' => 10,
        ]);

        $product = \App\Models\Product::where('name', 'Test Product')->firstOrFail();
        Storage::disk('public')->assertExists($product->image);
    }
}
