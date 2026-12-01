<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_product_to_cart(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Elektronika']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Myszka',
            'price' => 50.00,
            'stock' => 5,
        ]);

        $response = $this->actingAs($user)->post(route('cart.add', $product));

        $response->assertRedirect(route('cart.index'));
        $this->assertSame(1, session('cart')[$product->id]['quantity']);
    }

    public function test_user_cannot_add_out_of_stock_product_to_cart(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Elektronika']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Myszka',
            'price' => 50.00,
            'stock' => 0,
        ]);

        $response = $this->actingAs($user)->post(route('cart.add', $product));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');
        $this->assertEmpty(session('cart', []));
    }

    public function test_user_can_remove_product_from_cart(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Elektronika']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Myszka',
            'price' => 50.00,
            'stock' => 5,
        ]);

        $this->actingAs($user)->post(route('cart.add', $product));
        $response = $this->actingAs($user)->post(route('cart.remove', $product));

        $response->assertRedirect(route('cart.index'));
        $this->assertArrayNotHasKey($product->id, session('cart', []));
    }
}
