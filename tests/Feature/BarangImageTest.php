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

    public function test_owner_upload_is_saved_and_displayed_to_staff_and_customers(): void
    {
        Storage::fake('public');

        $this->withSession(['employee_role' => 'owner'])
            ->post(route('barang.store'), [
                'kode_barang' => 'BRG-001',
                'nama_barang' => 'Produk Contoh',
                'kategori' => 'Material',
                'satuan' => 'pcs',
                'harga_beli' => 10000,
                'harga_jual' => 15000,
                'stok' => 10,
                'stok_minimum' => 2,
                'gambar' => UploadedFile::fake()->image('produk.png'),
            ])->assertRedirect(route('owner.barang.index'));

        $barang = Barang::query()->firstOrFail();
        $this->assertNotNull($barang->gambar);
        Storage::disk('public')->assertExists($barang->gambar);

        $url = Storage::disk('public')->url($barang->gambar);
        $this->withSession(['employee_role' => 'employee'])
            ->get(route('employee.barang.index'))
            ->assertOk()
            ->assertSee($url);

        $this->get(route('store.catalog'))
            ->assertOk()
            ->assertSee($url);
    }
}
