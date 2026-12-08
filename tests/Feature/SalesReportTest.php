<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SalesReportTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_owner_can_view_and_export_an_empty_sales_report(): void
    {
        $this->withSession(['employee_role' => 'owner'])
            ->get(route('reports.sales'))
            ->assertOk()
            ->assertSee('Laporan penjualan')
            ->assertSee('Rp0');

        $this->withSession(['employee_role' => 'owner'])
            ->get(route('reports.preview'))
            ->assertOk()
            ->assertSee('Pratinjau laporan');

        $this->withSession(['employee_role' => 'owner'])
            ->get(route('reports.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_employee_cannot_access_owner_sales_reports(): void
    {
        $this->withSession(['employee_role' => 'employee'])
            ->get(route('reports.sales'))
            ->assertForbidden();

        $this->withSession(['employee_role' => 'employee'])
            ->get(route('reports.preview'))
            ->assertForbidden();

        $this->withSession(['employee_role' => 'employee'])
            ->get(route('reports.export'))
            ->assertForbidden();
    }
}
