<?php

namespace App\Http\Controllers;

use App\Models\StoreOrder;
use App\Models\StoreOrderItem;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesReportController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeOwner($request);

        return view('pages.reports.sales', $this->reportData($request));
    }

    public function preview(Request $request): View
    {
        $this->authorizeOwner($request);

        return view('pages.reports.preview', $this->reportData($request));
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorizeOwner($request);

        $report = $this->reportData($request);
        $filename = 'laporan-penjualan-'.$report['from']->format('Y-m-d').'-'.$report['to']->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($report): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Keterangan', 'Nilai'], ',', '"', '');
            fputcsv($output, ['Periode', $report['from']->format('d/m/Y').' - '.$report['to']->format('d/m/Y')], ',', '"', '');
            fputcsv($output, ['Total transaksi toko', $report['storeTransactions']], ',', '"', '');
            fputcsv($output, ['Omzet penjualan toko', $report['storeRevenue']], ',', '"', '');
            fputcsv($output, ['Pesanan online', $report['onlineOrders']], ',', '"', '');
            fputcsv($output, ['Omzet pesanan online', $report['onlineRevenue']], ',', '"', '');
            fputcsv($output, ['Total omzet', $report['totalRevenue']], ',', '"', '');
            fputcsv($output, ['Material terjual', $report['itemsSold']], ',', '"', '');
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * @return array{
     *     from: CarbonImmutable,
     *     to: CarbonImmutable,
     *     storeTransactions: int,
     *     storeRevenue: float,
     *     onlineOrders: int,
     *     onlineRevenue: float,
     *     totalRevenue: float,
     *     itemsSold: int,
     *     channelRows: Collection<int, array{label: string, count: int, revenue: float, share: float}>,
     *     salesTrend: Collection<int, array{label: string, revenue: float}>
     * }
     */
    private function reportData(Request $request): array
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);
        $from = CarbonImmutable::parse($filters['from'] ?? now()->startOfMonth()->toDateString())->startOfDay();
        $to = CarbonImmutable::parse($filters['to'] ?? now()->toDateString())->endOfDay();

        if ($to->lt($from)) {
            throw ValidationException::withMessages(['to' => 'Tanggal akhir harus sama atau setelah tanggal awal.']);
        }

        $storeTransactions = (int) Transaksi::query()->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])->count();
        $storeRevenue = (float) Transaksi::query()->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()])->sum('total_harga');
        $onlineOrders = (int) StoreOrder::query()->whereBetween('created_at', [$from, $to])->count();
        $onlineRevenue = (float) StoreOrder::query()->whereBetween('created_at', [$from, $to])->sum('total_amount');
        $itemsSold = (int) TransaksiDetail::query()
            ->whereHas('transaksi', fn ($query) => $query->whereBetween('tanggal', [$from->toDateString(), $to->toDateString()]))
            ->sum('jumlah');
        $itemsSold += (int) StoreOrderItem::query()
            ->whereHas('order', fn ($query) => $query->whereBetween('created_at', [$from, $to]))
            ->sum('quantity');
        $totalRevenue = $storeRevenue + $onlineRevenue;
        $storeShare = $totalRevenue > 0 ? round(($storeRevenue / $totalRevenue) * 100, 2) : 0.0;
        $onlineShare = $totalRevenue > 0 ? round(($onlineRevenue / $totalRevenue) * 100, 2) : 0.0;
        $salesTrend = collect(range(6, 0))->map(function (int $daysAgo) use ($to): array {
            $date = $to->subDays($daysAgo);
            $storeRevenue = (float) Transaksi::query()->whereDate('tanggal', $date->toDateString())->sum('total_harga');
            $onlineRevenue = (float) StoreOrder::query()->whereDate('created_at', $date->toDateString())->sum('total_amount');

            return ['label' => $date->translatedFormat('d M'), 'revenue' => $storeRevenue + $onlineRevenue];
        });

        return [
            'from' => $from,
            'to' => $to,
            'storeTransactions' => $storeTransactions,
            'storeRevenue' => $storeRevenue,
            'onlineOrders' => $onlineOrders,
            'onlineRevenue' => $onlineRevenue,
            'totalRevenue' => $totalRevenue,
            'itemsSold' => $itemsSold,
            'channelRows' => collect([
                ['label' => 'Penjualan di toko', 'count' => $storeTransactions, 'revenue' => $storeRevenue, 'share' => $storeShare],
                ['label' => 'Pesanan online', 'count' => $onlineOrders, 'revenue' => $onlineRevenue, 'share' => $onlineShare],
            ]),
            'salesTrend' => $salesTrend,
        ];
    }

    private function authorizeOwner(Request $request): void
    {
        abort_unless($request->session()->get('employee_role') === 'owner', 403);
    }
}
