<?php

namespace Tests\Feature;

use App\Models\StoreOrder;
use App\Models\StoreOrderItem;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class EmployeeOrderTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_staff_can_view_an_order_and_update_its_pickup_status(): void
    {
        $order = $this->createOrder('pickup', 'Diproses');

        $this->withSession(['employee_role' => 'employee'])
            ->get(route('employee.orders'))
            ->assertOk()
            ->assertSee($order->customer_name)
            ->assertSee('Tandai siap diambil');

        $this->withSession(['employee_role' => 'employee'])
            ->patch(route('employee.orders.update', $order), ['action' => 'ready'])
            ->assertRedirect(route('employee.orders', ['selected' => $order->public_id]));

        $this->assertDatabaseHas('store_orders', [
            'id' => $order->id,
            'status' => 'Siap diambil',
        ]);
    }

    public function test_staff_cannot_mark_a_delivery_order_ready_for_pickup(): void
    {
        $order = $this->createOrder('delivery', 'Diproses');

        $this->withSession(['employee_role' => 'employee'])
            ->patch(route('employee.orders.update', $order), ['action' => 'ready'])
            ->assertUnprocessable();

        $this->assertDatabaseHas('store_orders', [
            'id' => $order->id,
            'status' => 'Diproses',
        ]);
    }

    public function test_online_orders_require_the_demo_employee_context(): void
    {
        $this->get(route('employee.orders'))->assertForbidden();
    }

    public function test_completed_online_orders_are_included_in_transaction_history(): void
    {
        $completedOrder = $this->createOrder('pickup', 'Selesai');
        $pendingOrder = $this->createOrder('delivery', 'Dikirim');
        StoreOrderItem::query()->create([
            'store_order_id' => $completedOrder->id,
            'product_name' => 'Semen Putih Tiga Roda',
            'unit' => 'sak',
            'quantity' => 4,
            'unit_price' => 120000,
            'subtotal' => 480000,
        ]);

        $this->withSession(['employee_role' => 'employee'])
            ->get(route('employee.transaksi.index'))
            ->assertOk()
            ->assertSee('ONL-'.$completedOrder->public_id)
            ->assertSee('Semen Putih Tiga Roda')
            ->assertDontSee('ONL-'.$pendingOrder->public_id);
    }

    private function createOrder(string $fulfillment, string $status): StoreOrder
    {
        return StoreOrder::query()->create([
            'public_id' => (string) Str::uuid(),
            'customer_name' => 'Rani Pratama',
            'customer_phone' => '081234567890',
            'fulfillment' => $fulfillment,
            'payment_method' => 'transfer',
            'status' => $status,
            'total_amount' => 125000,
        ]);
    }
}
