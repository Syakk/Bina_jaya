<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StoreOrder;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index()
    {
        $transactions = Transaksi::with('details.barang')->get()->map(function (Transaksi $transaction): object {
            return (object) [
                'kode_transaksi' => $transaction->kode_transaksi,
                'tanggal' => $transaction->tanggal,
                'details' => $transaction->details,
                'total_harga' => $transaction->total_harga,
                'keterangan' => $transaction->keterangan,
                'sort_date' => $transaction->tanggal->timestamp,
            ];
        });
        $onlineOrders = StoreOrder::query()->with('items')->where('status', 'Selesai')->get()->map(function (StoreOrder $order): object {
            return (object) [
                'kode_transaksi' => 'ONL-'.$order->public_id,
                'tanggal' => $order->updated_at,
                'details' => $order->items->map(fn ($item): object => (object) [
                    'jumlah' => $item->quantity,
                    'barang' => (object) ['nama_barang' => $item->product_name, 'satuan' => $item->unit],
                ]),
                'total_harga' => $order->total_amount,
                'keterangan' => 'Pesanan online · '.$order->customer_name,
                'sort_date' => $order->updated_at->timestamp,
            ];
        });
        $allTransactions = $transactions->concat($onlineOrders)->sortByDesc('sort_date')->values();
        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $transaksis = new LengthAwarePaginator(
            $allTransactions->forPage($page, $perPage),
            $allTransactions->count(),
            $perPage,
            $page,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

        return view('pages.transaksi.index', [
            'transaksis' => $transaksis,
            'transactionIndexRoute' => $this->transactionIndexRouteName(),
            'cashierCreateRoute' => $this->cashierRouteName('create'),
        ]);
    }

    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();

        return view('pages.transaksi.create', [
            'barangs' => $barangs,
            'transactionIndexRoute' => $this->transactionIndexRouteName(),
            'cashierStoreRoute' => $this->cashierRouteName('store'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.barang_id' => 'required|exists:barangs,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $totalHarga = 0;

                $transaksi = Transaksi::create([
                    'kode_transaksi' => 'TRX-'.now()->format('Ymd').'-'.strtoupper(Str::random(4)),
                    'tanggal' => $request->tanggal,
                    'keterangan' => $request->keterangan,
                    'total_harga' => 0,
                ]);

                foreach ($request->items as $item) {
                    // Kunci baris barang selama transaksi berlangsung untuk mencegah stok minus
                    $barang = Barang::where('id', $item['barang_id'])->lockForUpdate()->firstOrFail();

                    if ($barang->stok < $item['jumlah']) {
                        throw new \Exception("Stok {$barang->nama_barang} tidak mencukupi (Sisa: {$barang->stok} {$barang->satuan}).");
                    }

                    $subtotal = $barang->harga_jual * $item['jumlah'];
                    $totalHarga += $subtotal;

                    TransaksiDetail::create([
                        'transaksi_id' => $transaksi->id,
                        'barang_id' => $barang->id,
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $barang->harga_jual,
                        'subtotal' => $subtotal,
                    ]);

                    // Pemotongan stok otomatis
                    $barang->decrement('stok', $item['jumlah']);
                }

                $transaksi->update(['total_harga' => $totalHarga]);
            });

            return redirect()->route($this->transactionIndexRouteName())->with('success', 'Transaksi berhasil disimpan dan stok otomatis terpotong.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    private function transactionIndexRouteName(): string
    {
        return session('employee_role') === 'owner' ? 'owner.transaksi.index' : 'employee.transaksi.index';
    }

    private function cashierRouteName(string $action): string
    {
        $role = session('employee_role') === 'owner' ? 'owner' : 'employee';

        return $role.'.transaksi.'.$action;
    }
}
