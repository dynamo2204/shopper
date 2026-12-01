<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_orders_and_change_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $klient = User::factory()->create(['role' => 'klient']);

        $order = Order::create([
            'user_id' => $klient->id,
            'total' => 114.00,
            'status' => 'w przygotowaniu',
            'shipping_first_name' => 'Jan',
            'shipping_last_name' => 'Kowalski',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('Jan Kowalski');

        $this->actingAs($admin)
            ->patch(route('admin.orders.updateStatus', $order), [
                'status' => 'wysłane',
            ])
            ->assertRedirect(route('admin.orders.index'));

        $this->assertSame('wysłane', $order->fresh()->status);
    }

    public function test_klient_cannot_access_admin_orders(): void
    {
        $klient = User::factory()->create(['role' => 'klient']);

        $this->actingAs($klient)
            ->get(route('admin.orders.index'))
            ->assertForbidden();
    }

    public function test_admin_does_not_see_cart_or_my_orders_in_navbar(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertDontSee('Koszyk');
        $response->assertDontSee('Moje zamówienia');
        $response->assertSee('Zamówienia');
    }
}
