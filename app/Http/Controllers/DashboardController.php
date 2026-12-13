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
        $role = $request->session()->get('employee_role');

        if (! in_array($role, ['employee', 'owner'], true)) {
            return redirect()->route('employee.login');
        }

        if ($role === 'owner') {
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
        $pesananSelesaiHariIni = StoreOrder::query()->where('status', 'Selesai')->whereDate('updated_at', now()->toDateString())->count();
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
            'pesananSelesaiHariIni',
            'pesananTerbaru'
        ));
    }

    private function ownerDashboard(): View
    {
        $today = now()->toDateString();
        $storeSalesToday = Transaksi::query()->whereDate('tanggal', $today);
        $onlineSalesToday = StoreOrder::query()->whereDate('created_at', $today);
        $omzetHariIni = (float) (clone $storeSalesToday)->sum('total_harga') + (float) (clone $onlineSalesToday)->sum('total_amount');
        $transaksiHariIni = (clone $storeSalesToday)->count() + (clone $onlineSalesToday)->count();
        $pesananDiproses = StoreOrder::query()->whereIn('status', ['Pesanan dibuat', 'Diproses'])->count();
        $barangMenipis = Barang::query()
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(4)
            ->get();
        $salesTrend = collect(range(6, 0))->map(function (int $daysAgo): array {
            $date = now()->subDays($daysAgo);
            $storeRevenue = (float) Transaksi::query()->whereDate('tanggal', $date->toDateString())->sum('total_harga');
            $onlineRevenue = (float) StoreOrder::query()->whereDate('created_at', $date->toDateString())->sum('total_amount');

            return [
                'label' => $date->translatedFormat('d M'),
                'total' => $storeRevenue + $onlineRevenue,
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
