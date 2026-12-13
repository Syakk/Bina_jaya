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

        $this->get(route('barang.create'))->assertOk();

        $this->get(route('employee.transaksi.index'))
            ->assertOk()
            ->assertSee('Belum ada transaksi tercatat.');

        $this->get(route('employee.transaksi.create'))
            ->assertOk()
            ->assertSee('Kasir digital');
    }
}
