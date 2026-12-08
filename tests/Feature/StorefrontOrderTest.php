<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\StoreOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class StorefrontOrderTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_checkout_persists_order_and_item_snapshot_for_later_retrieval(): void
    {
        $product = $this->createProduct();
        $this->actingAs(User::factory()->create(['role' => 'customer']));

        $this->withSession(['store_cart' => [$product->id => 2]])
            ->post(route('store.order.store'), [
                'fulfillment' => 'delivery',
                'payment' => 'transfer',
                'name' => 'Siti Rahma',
                'phone' => '081234567890',
                'address' => 'Jl. Merdeka 10',
            ])
            ->assertRedirect();

        $order = StoreOrder::query()->with('items')->firstOrFail();

        $this->assertDatabaseHas('store_orders', [
            'id' => $order->id,
            'customer_name' => 'Siti Rahma',
            'fulfillment' => 'delivery',
            'payment_method' => 'transfer',
            'total_amount' => '340000.00',
            'shipping_fee' => '50000.00',
        ]);
        $this->assertDatabaseHas('store_order_items', [
            'store_order_id' => $order->id,
            'barang_id' => $product->id,
            'product_name' => 'Semen Tiga Roda',
            'quantity' => 2,
            'unit_price' => '145000.00',
            'subtotal' => '290000.00',
        ]);

        $this->flushSession()
            ->get(route('store.status', $order->public_id))
            ->assertOk()
            ->assertSee($order->public_id)
            ->assertSee('340.000');

        $this->get(route('store.receipt', $order->public_id))
            ->assertOk()
            ->assertSee('Bukti pesanan')
            ->assertSee('Semen Tiga Roda')
            ->assertSee('50.000');

        $this->get(route('store.account', ['order' => $order->public_id]))
            ->assertOk()
            ->assertSee($order->public_id)
            ->assertSee('Lihat status pesanan');
    }

    public function test_pickup_order_is_saved_without_delivery_fee(): void
    {
        $product = $this->createProduct();
        $this->actingAs(User::factory()->create(['role' => 'customer']));

        $this->withSession(['store_cart' => [$product->id => 1]])
            ->post(route('store.order.store'), [
                'fulfillment' => 'pickup',
                'payment' => 'cash',
                'name' => 'Siti Rahma',
                'phone' => '081234567890',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('store_orders', [
            'fulfillment' => 'pickup',
            'payment_method' => 'cash',
            'shipping_fee' => '0.00',
            'total_amount' => '145000.00',
        ]);
    }

    public function test_delivery_checkout_requires_an_address(): void
    {
        $product = $this->createProduct();
        $this->actingAs(User::factory()->create(['role' => 'customer']));

        $this->withSession(['store_cart' => [$product->id => 1]])
            ->post(route('store.order.store'), [
                'fulfillment' => 'delivery',
                'payment' => 'qris',
                'name' => 'Siti Rahma',
                'phone' => '081234567890',
            ])
            ->assertSessionHasErrors('address');

        $this->assertDatabaseCount('store_orders', 0);
    }

    public function test_cart_addition_quantity_update_and_removal_follow_product_stock(): void
    {
        $product = $this->createProduct();

        $this->post(route('store.cart.add', $product), ['quantity' => 2])
            ->assertRedirect()
            ->assertSessionHas('store_cart', [$product->id => 2]);

        $this->patch(route('store.cart.update', $product), ['quantity' => 5])
            ->assertRedirect()
            ->assertSessionHas('store_cart', [$product->id => 5]);

        $this->patch(route('store.cart.update', $product), ['quantity' => 0])
            ->assertRedirect()
            ->assertSessionHas('store_cart', []);
    }

    public function test_checkout_rejects_a_cart_that_exceeds_current_stock_without_creating_an_order(): void
    {
        $product = $this->createProduct();
        $this->actingAs(User::factory()->create(['role' => 'customer']));

        $this->withSession(['store_cart' => [$product->id => 13]])
            ->post(route('store.order.store'), [
                'fulfillment' => 'pickup',
                'payment' => 'cash',
                'name' => 'Siti Rahma',
                'phone' => '081234567890',
            ])
            ->assertUnprocessable();

        $this->assertDatabaseCount('store_orders', 0);
        $this->assertDatabaseCount('store_order_items', 0);
    }

    public function test_catalog_renders_an_empty_state_when_inventory_is_empty(): void
    {
        $this->get(route('store.catalog'))
            ->assertOk()
            ->assertSee('Menampilkan 0 material')
            ->assertSee('Tidak ada produk yang cocok dengan filter ini.');
    }

    public function test_product_detail_shows_out_of_stock_state_and_unknown_products_are_not_found(): void
    {
        $product = $this->createProduct();
        $product->update(['stok' => 0]);

        $this->get(route('store.product', $product))
            ->assertOk()
            ->assertSee('Stok habis')
            ->assertSee(asset('assets/figma/cement-three-roads.png'));

        $this->get('/produk/999999')->assertNotFound();
    }

    public function test_transfer_proof_is_stored_and_linked_to_the_order(): void
    {
        Storage::fake('local');
        $order = StoreOrder::query()->create([
            'public_id' => (string) Str::uuid(),
            'customer_name' => 'Siti Rahma',
            'customer_phone' => '081234567890',
            'fulfillment' => 'pickup',
            'payment_method' => 'transfer',
            'status' => 'Pesanan dibuat',
            'total_amount' => 145000,
        ]);

        $this->post(route('store.payment-proof', $order->public_id), [
            'payment_proof' => UploadedFile::fake()->image('bukti-transfer.jpg'),
        ])->assertRedirect(route('store.status', $order->public_id));

        $order->refresh();
        $this->assertNotNull($order->payment_proof_path);
        Storage::disk('local')->assertExists($order->payment_proof_path);
    }

    public function test_payment_proof_is_rejected_for_non_transfer_orders(): void
    {
        Storage::fake('local');
        $order = StoreOrder::query()->create([
            'public_id' => (string) Str::uuid(),
            'customer_name' => 'Siti Rahma',
            'customer_phone' => '081234567890',
            'fulfillment' => 'pickup',
            'payment_method' => 'qris',
            'status' => 'Pesanan dibuat',
            'total_amount' => 145000,
        ]);

        $this->post(route('store.payment-proof', $order->public_id), [
            'payment_proof' => UploadedFile::fake()->image('bukti-transfer.jpg'),
        ])->assertForbidden();

        $this->assertNull($order->fresh()->payment_proof_path);
        Storage::disk('local')->assertEmpty();
    }

    public function test_non_image_payment_proof_is_rejected(): void
    {
        Storage::fake('local');
        $order = StoreOrder::query()->create([
            'public_id' => (string) Str::uuid(),
            'customer_name' => 'Siti Rahma',
            'customer_phone' => '081234567890',
            'fulfillment' => 'pickup',
            'payment_method' => 'transfer',
            'status' => 'Pesanan dibuat',
            'total_amount' => 145000,
        ]);

        $this->post(route('store.payment-proof', $order->public_id), [
            'payment_proof' => UploadedFile::fake()->create('bukti-transfer.php', 5, 'text/plain'),
        ])->assertSessionHasErrors('payment_proof');

        $this->assertNull($order->fresh()->payment_proof_path);
        Storage::disk('local')->assertEmpty();
    }

    private function createProduct(): Barang
    {
        return Barang::query()->create([
            'kode_barang' => 'SEMEN-001',
            'nama_barang' => 'Semen Tiga Roda',
            'kategori' => 'Semen & perekat',
            'satuan' => 'sak',
            'harga_beli' => 120000,
            'harga_jual' => 145000,
            'stok' => 12,
            'stok_minimum' => 3,
        ]);
    }
}
