<?php

namespace App\Http\Controllers;

use App\Models\StoreOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeOrderController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(in_array($request->session()->get('employee_role'), ['employee', 'owner'], true), 403);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:all,Pesanan dibuat,Diproses,Siap diambil,Dikirim,Selesai'],
            'selected' => ['nullable', 'string', 'max:36'],
        ]);
        $query = StoreOrder::query()->with('items')->latest();

        if (filled($filters['q'] ?? null)) {
            $term = $filters['q'];
            $query->where(function ($builder) use ($term): void {
                $builder->where('public_id', 'like', '%'.$term.'%')
                    ->orWhere('customer_name', 'like', '%'.$term.'%')
                    ->orWhere('customer_phone', 'like', '%'.$term.'%');
            });
        }

        if (filled($filters['status'] ?? null) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        $orders = $query->paginate(10)->withQueryString();
        $selectedOrder = $orders->getCollection()->firstWhere('public_id', $filters['selected'] ?? null)
            ?? $orders->getCollection()->first();
        $statusCounts = StoreOrder::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('pages.orders.index', compact('orders', 'selectedOrder', 'statusCounts'));
    }

    public function update(Request $request, StoreOrder $order): RedirectResponse
    {
        abort_unless(in_array($request->session()->get('employee_role'), ['employee', 'owner'], true), 403);

        $validated = $request->validate([
            'action' => ['required', 'in:prepare,ready,ship'],
        ]);

        $currentStatus = $order->status;
        $nextStatus = match ($validated['action']) {
            'prepare' => 'Diproses',
            'ready' => 'Siap diambil',
            'ship' => 'Dikirim',
        };

        abort_unless(in_array($currentStatus, ['Pesanan dibuat', 'Menunggu verifikasi', 'Diproses'], true), 422, 'Status pesanan ini tidak dapat diubah lagi.');

        if ($validated['action'] === 'ready') {
            abort_unless($order->fulfillment === 'pickup' && $currentStatus === 'Diproses', 422, 'Pesanan ambil sendiri harus diproses sebelum ditandai siap.');
        }

        if ($validated['action'] === 'ship') {
            abort_unless($order->fulfillment === 'delivery' && $currentStatus === 'Diproses', 422, 'Pesanan antar harus diproses sebelum ditandai dikirim.');
        }

        $order->update(['status' => $nextStatus]);

        return redirect()->route('employee.orders', ['selected' => $order->public_id])
            ->with('success', 'Status pesanan diperbarui menjadi '.$nextStatus.'.');
    }
}
