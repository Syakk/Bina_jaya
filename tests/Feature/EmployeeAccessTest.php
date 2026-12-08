<?php

namespace Tests\Feature;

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
            ->assertSee('Ini simulasi peran, bukan autentikasi akun sebenarnya.')
            ->assertDontSee('TailAdmin - Laravel Dashboard Template');

        $this->post(route('employee.access'), ['role' => 'employee'])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('employee_role', 'employee');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Siap melayani hari ini?')
            ->assertSee('Antrean pesanan online');
    }

    public function test_owner_demo_access_opens_the_owner_dashboard(): void
    {
        $this->post(route('employee.access'), ['role' => 'owner'])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('employee_role', 'owner');

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan usaha')
            ->assertSee('Penjualan 7 hari terakhir');
    }

    public function test_employee_demo_access_rejects_an_unknown_role(): void
    {
        $this->post(route('employee.access'), ['role' => 'administrator'])
            ->assertSessionHasErrors('role');
    }

    public function test_employee_workspace_pages_render_with_an_empty_database(): void
    {
        $this->withSession(['employee_role' => 'employee'])
            ->get(route('barang.index'))
            ->assertOk()
            ->assertSee('Belum ada data barang.')
            ->assertDontSee('TailAdmin - Laravel Dashboard Template');

        $this->get(route('barang.create'))->assertOk();

        $this->get(route('transaksi.index'))
            ->assertOk()
            ->assertSee('Belum ada transaksi tercatat.');

        $this->get(route('transaksi.create'))
            ->assertOk()
            ->assertSee('Kasir digital');
    }
}
