<?php

namespace Tests\Feature;

use App\Models\Order;
use Database\Seeders\OrderSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_orders_page_shows_database_backed_summary_and_filters_by_status(): void
    {
        $this->seed(OrderSeeder::class);

        $this->assertSame(52, Order::query()->count());
        $this->assertSame(12, Order::query()->whereIn('status', ['confirmed', 'shipped'])->count());

        $this->get(route('orders.index'))
            ->assertOk()
            ->assertSee('Kelola Pesanan Pelanggan')
            ->assertSee('52 Pesanan')
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee('Ubah Pesanan Pelanggan')
            ->assertSee('Pesanan Varietas Melon')
            ->assertSee('Simpan Perubahan')
            ->assertSee('35 Pesanan');

        $this->get(route('orders.index', ['status' => 'shipped']))
            ->assertOk()
            ->assertSee('Wahyu')
            ->assertDontSee('Tri Wahyudi');
    }

    public function test_order_search_and_delivery_method_filters_can_be_combined(): void
    {
        $this->seed(OrderSeeder::class);

        $this->get(route('orders.index', [
            'status' => 'all',
            'search' => 'Tri Wahyudi',
            'delivery_method' => 'delivery',
        ]))
            ->assertOk()
            ->assertSee('Tri Wahyudi')
            ->assertDontSee('Nur Sakti');
    }

    public function test_orders_can_be_confirmed_updated_and_deleted(): void
    {
        $this->seed(OrderSeeder::class);
        $order = Order::query()->where('status', 'pending')->firstOrFail();

        $this->patch(route('orders.confirm', $order))
            ->assertRedirect(route('orders.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'confirmed']);

        $this->patch(route('orders.update-status', $order), ['status' => 'shipped'])
            ->assertRedirect(route('orders.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'shipped']);

        $this->delete(route('orders.destroy', $order))
            ->assertRedirect(route('orders.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
    }

    public function test_order_status_updates_reject_unknown_statuses(): void
    {
        $order = Order::query()->create([
            'customer_name' => 'Pelanggan Uji',
            'customer_whatsapp' => '0812-0000-0000',
            'order_summary' => 'Melon Golden Aroma (1 kg)',
            'total_weight_kg' => 1,
            'total_amount' => 45000,
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'status' => 'pending',
            'order_date' => '2026-12-07',
        ]);

        $this->from(route('orders.index'))
            ->patch(route('orders.update-status', $order), ['status' => 'invalid'])
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'pending']);
    }

    public function test_order_details_can_be_updated_from_the_edit_modal_form(): void
    {
        $this->seed(OrderSeeder::class);
        $order = Order::query()->where('customer_name', 'Tri Wahyudi')->firstOrFail();

        $this->patch(route('orders.update', $order), [
            'customer_name' => 'Tri Wahyudi Baru',
            'customer_whatsapp' => '0812-9999-8888',
            'order_summary' => 'Melon Golden Aroma (4 kg)',
            'total_weight_kg' => '4',
            'delivery_method' => 'pickup',
            'total_amount' => '206.000',
            'status' => 'confirmed',
            'notes' => 'Diambil sore hari.',
        ])
            ->assertRedirect(route('orders.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'customer_name' => 'Tri Wahyudi Baru',
            'customer_whatsapp' => '0812-9999-8888',
            'order_summary' => 'Melon Golden Aroma (4 kg)',
            'total_weight_kg' => '4.00',
            'delivery_method' => 'pickup',
            'shipping_cost' => 0,
            'total_amount' => 206000,
            'status' => 'confirmed',
            'notes' => 'Diambil sore hari.',
        ]);
    }

    public function test_order_update_rejects_invalid_amount_and_delivery_method(): void
    {
        $this->seed(OrderSeeder::class);
        $order = Order::query()->where('customer_name', 'Tri Wahyudi')->firstOrFail();

        $this->from(route('orders.index'))
            ->patch(route('orders.update', $order), [
                'customer_name' => 'Tri Wahyudi',
                'customer_whatsapp' => '0812-3456-7890',
                'order_summary' => 'Melon Golden Aroma (3 kg)',
                'total_weight_kg' => 3,
                'delivery_method' => 'teleport',
                'total_amount' => '20.60',
                'status' => 'pending',
                'notes' => '',
            ])
            ->assertSessionHasErrors(['delivery_method', 'total_amount']);
    }
}
