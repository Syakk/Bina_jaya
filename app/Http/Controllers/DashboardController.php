<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StoreOrder;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (! in_array($request->session()->get('employee_role'), ['employee', 'owner'], true)) {
            return redirect()->route('employee.login');
        }

        if ($request->session()->get('employee_role') === 'owner') {
            return $this->ownerDashboard();
        }

        $totalBarang = Barang::count();
        $totalStok = Barang::sum('stok');
        $barangMenipis = Barang::whereColumn('stok', '<=', 'stok_minimum')->orderBy('stok')->get();
        $stokMenipisCount = $barangMenipis->count();
        $totalTransaksi = Transaksi::count();
        $pesananMasuk = StoreOrder::query()->whereIn('status', ['Pesanan dibuat', 'Diproses'])->count();
        $pesananSiap = StoreOrder::query()->where('status', 'Siap diambil')->count();
        $pesananDikirim = StoreOrder::query()->where('status', 'Dikirim')->count();
        $pesananTerbaru = StoreOrder::query()->with('items')->latest()->limit(3)->get();

        return view('pages.dashboard.ecommerce', compact(
            'totalBarang',
            'totalStok',
            'barangMenipis',
            'stokMenipisCount',
            'totalTransaksi',
            'pesananMasuk',
            'pesananSiap',
            'pesananDikirim',
            'pesananTerbaru'
        ));
    }

    private function ownerDashboard(): View
    {
        $today = now()->toDateString();
        $omzetHariIni = Transaksi::query()->whereDate('tanggal', $today)->sum('total_harga');
        $transaksiHariIni = Transaksi::query()->whereDate('tanggal', $today)->count();
        $pesananDiproses = StoreOrder::query()->whereIn('status', ['Pesanan dibuat', 'Diproses'])->count();
        $barangMenipis = Barang::query()
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(4)
            ->get();
        $salesTrend = collect(range(6, 0))->map(function (int $daysAgo): array {
            $date = now()->subDays($daysAgo);

            return [
                'label' => $date->translatedFormat('d M'),
                'total' => (float) Transaksi::query()->whereDate('tanggal', $date->toDateString())->sum('total_harga'),
            ];
        });

        return view('pages.dashboard.owner', compact(
            'omzetHariIni',
            'transaksiHariIni',
            'pesananDiproses',
            'barangMenipis',
            'salesTrend'
        ));
    }
}
