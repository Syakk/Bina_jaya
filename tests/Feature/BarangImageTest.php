<?php

namespace Tests\Feature;

use App\Models\Barang;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BarangImageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_uploaded_image_is_visible_in_inventory_and_customer_catalog(): void
    {
        Storage::fake('public');

        $this->withSession(['employee_role' => 'owner'])
            ->post(route('barang.store'), [
                'kode_barang' => 'SEMEN-001',
                'nama_barang' => 'Semen Contoh',
                'kategori' => 'Semen',
                'satuan' => 'sak',
                'harga_beli' => 100000,
                'harga_jual' => 120000,
                'stok' => 10,
                'stok_minimum' => 2,
                'gambar' => UploadedFile::fake()->image('semen.png'),
            ])->assertRedirect(route('barang.index'));

        $barang = Barang::query()->firstOrFail();
        $this->assertNotNull($barang->gambar);
        Storage::disk('public')->assertExists($barang->gambar);

        $this->withSession(['employee_role' => 'employee'])
            ->get(route('barang.index'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($barang->gambar));

        $this->get(route('store.catalog'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($barang->gambar));
    }

    public function test_editing_product_without_a_new_image_keeps_its_existing_image(): void
    {
        Storage::fake('public');
        $gambar = UploadedFile::fake()->image('cat.png')->store('products', 'public');
        $barang = Barang::query()->create([
            'kode_barang' => 'CAT-001',
            'nama_barang' => 'Cat Putih',
            'gambar' => $gambar,
            'kategori' => 'Cat',
            'satuan' => 'kaleng',
            'harga_beli' => 50000,
            'harga_jual' => 65000,
            'stok' => 5,
            'stok_minimum' => 1,
        ]);

        $this->withSession(['employee_role' => 'owner'])
            ->put(route('barang.update', $barang), [
                'kode_barang' => 'CAT-001',
                'nama_barang' => 'Cat Putih Premium',
                'kategori' => 'Cat',
                'satuan' => 'kaleng',
                'harga_beli' => 50000,
                'harga_jual' => 65000,
                'stok' => 5,
                'stok_minimum' => 1,
            ])->assertRedirect(route('barang.index'));

        $this->assertSame($gambar, $barang->fresh()->gambar);
        Storage::disk('public')->assertExists($gambar);
    }
}
