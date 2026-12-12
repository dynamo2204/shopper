<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_place_order(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Elektronika']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Klawiatura',
            'price' => 100.00,
            'stock' => 5,
        ]);

        $this->actingAs($user)->post(route('cart.add', $product));

        $this->actingAs($user)->post(route('checkout.prepare'), [
            'shipping_first_name' => 'Jan',
            'shipping_last_name' => 'Kowalski',
            'shipping_phone' => '123456789',
            'shipping_email' => 'jan@example.com',
            'shipping_address' => 'Kwiatowa 10',
            'shipping_postal_code' => '64-100',
            'shipping_city' => 'Leszno',
        ])->assertOk();

        $response = $this->actingAs($user)->post(route('order.store'));

        $response->assertRedirect(route('orders.index'));
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total' => 100.00 + config('shop.shipping_cost'),
        ]);
        $this->get(route('orders.index'))->assertOk()->assertDontSee('Status:');
        $this->assertSame(4, $product->fresh()->stock);
    }

    public function test_order_fails_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Elektronika']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Klawiatura',
            'price' => 100.00,
            'stock' => 1,
        ]);

        $this->actingAs($user)->post(route('cart.add', $product));

        $this->actingAs($user)->post(route('checkout.prepare'), [
            'shipping_first_name' => 'Jan',
            'shipping_last_name' => 'Kowalski',
            'shipping_phone' => '123456789',
            'shipping_email' => 'jan@example.com',
            'shipping_address' => 'Kwiatowa 10',
            'shipping_postal_code' => '64-100',
            'shipping_city' => 'Leszno',
        ])->assertOk();

        $product->update(['stock' => 0]);

        $response = $this->actingAs($user)->post(route('order.store'));

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseCount('orders', 0);
    }
}
