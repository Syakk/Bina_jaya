<?php

namespace Tests\Feature;

use App\Models\Barang;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class EmployeeAccessTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_employee_demo_access_opens_the_employee_dashboard(): void
    {
        $this->get(route('employee.login'))
            ->assertOk()
            ->assertSee('Masuk ke ruang kerja')
            ->assertSee('akun Owner atau Pegawai yang ditetapkan di kode aplikasi')
            ->assertDontSee('TailAdmin - Laravel Dashboard Template');

        $this->post(route('employee.access'), [
            'email' => 'pegawai@gmail.com',
            'password' => 'pegawai123',
        ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('employee_role', 'employee');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Siap melayani hari ini?')
            ->assertSee('Antrean pesanan online');
    }

    public function test_owner_demo_access_opens_the_owner_dashboard(): void
    {
        $this->post(route('employee.access'), [
            'email' => 'owner@gmail.com',
            'password' => 'owner123',
        ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('employee_role', 'owner');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan usaha')
            ->assertSee('Penjualan 7 hari terakhir');
    }

    public function test_owner_and_employee_logins_reject_incorrect_passwords(): void
    {
        $this->post(route('employee.access'), [
            'email' => 'owner@gmail.com',
            'password' => 'salah',
        ])->assertSessionHasErrors('email')->assertSessionMissing('employee_role');

        $this->post(route('employee.access'), [
            'email' => 'pegawai@gmail.com',
            'password' => 'salah',
        ])->assertSessionHasErrors('email')->assertSessionMissing('employee_role');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_employee_workspace_pages_render_with_an_empty_database(): void
    {
        $this->withSession(['employee_role' => 'employee'])
            ->get(route('employee.barang.index'))
            ->assertOk()
            ->assertSee('Belum ada data barang.')
            ->assertDontSee('TailAdmin - Laravel Dashboard Template');

        $this->get(route('barang.create'))->assertForbidden();

        $this->get(route('employee.transaksi.index'))
            ->assertOk()
            ->assertSee('Belum ada transaksi tercatat.');

        $this->get(route('employee.transaksi.create'))
            ->assertOk()
            ->assertSee('Kasir digital');
    }

    public function test_employee_can_only_view_products_and_stock_while_owner_can_manage_them(): void
    {
        $barang = Barang::query()->create([
            'kode_barang' => 'SEM-001',
            'nama_barang' => 'Semen Contoh',
            'satuan' => 'sak',
            'harga_beli' => 90000,
            'harga_jual' => 100000,
            'stok' => 12,
            'stok_minimum' => 3,
        ]);

        $this->withSession(['employee_role' => 'employee'])
            ->get(route('employee.barang.index', ['view' => 'stock']))
            ->assertOk()
            ->assertSee('Semen Contoh')
            ->assertDontSee('Sesuaikan')
            ->assertDontSee('Barang masuk');

        $this->get(route('barang.edit', $barang))->assertForbidden();
        $this->patch(route('barang.update-stok', $barang), ['tipe' => 'tambah', 'jumlah' => 5])->assertForbidden();

        $this->assertDatabaseHas('barangs', ['id' => $barang->id, 'stok' => 12]);

        $this->withSession(['employee_role' => 'owner'])
            ->get(route('owner.barang.index'))
            ->assertOk()
            ->assertSee('Tambah produk')
            ->assertSee('Edit');

        $this->get(route('barang.create'))->assertOk();
    }

    public function test_owner_and_employee_can_filter_products_by_category_and_stock_status(): void
    {
        Barang::query()->create([
            'kode_barang' => 'SEM-LOW',
            'nama_barang' => 'Semen Stok Rendah',
            'kategori' => 'Semen',
            'satuan' => 'sak',
            'stok' => 2,
            'stok_minimum' => 5,
        ]);
        Barang::query()->create([
            'kode_barang' => 'PIP-OK',
            'nama_barang' => 'Pipa Stok Aman',
            'kategori' => 'Pipa',
            'satuan' => 'batang',
            'stok' => 20,
            'stok_minimum' => 5,
        ]);

        $this->withSession(['employee_role' => 'employee'])
            ->get(route('employee.barang.index', ['view' => 'stock', 'category' => 'Semen', 'stock_status' => 'low']))
            ->assertOk()
            ->assertSee('Semen Stok Rendah')
            ->assertSee('Semua kategori')
            ->assertDontSee('Terapkan')
            ->assertDontSee('Pipa Stok Aman');

        $this->withSession(['employee_role' => 'owner'])
            ->get(route('owner.barang.index', ['category' => 'Pipa', 'stock_status' => 'normal']))
            ->assertOk()
            ->assertSee('Pipa Stok Aman')
            ->assertDontSee('Semen Stok Rendah');
    }
}
