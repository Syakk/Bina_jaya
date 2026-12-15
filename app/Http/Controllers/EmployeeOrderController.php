<?php

namespace App\Http\Controllers;

use App\Models\StoreOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeOrderController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(in_array($request->session()->get('employee_role'), ['employee', 'owner'], true), 403);

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:all,Pesanan dibuat,Diproses,Siap diambil,Dikirim,Selesai,payment_pending'],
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

        if (($filters['status'] ?? null) === 'payment_pending') {
            $query->where('payment_status', 'submitted');
        } elseif (filled($filters['status'] ?? null) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        $orders = $query->paginate(10)->withQueryString();
        $selectedOrder = $orders->getCollection()->firstWhere('public_id', $filters['selected'] ?? null)
            ?? $orders->getCollection()->first();
        $statusCounts = StoreOrder::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');
        $paymentProofCount = StoreOrder::query()->where('payment_status', 'submitted')->count();

        return view('pages.orders.index', [
            'orders' => $orders,
            'selectedOrder' => $selectedOrder,
            'statusCounts' => $statusCounts,
            'paymentProofCount' => $paymentProofCount,
            'ordersIndexRoute' => $this->ordersIndexRouteName($request),
        ]);
    }

    public function update(Request $request, StoreOrder $order): RedirectResponse
    {
        abort_unless(in_array($request->session()->get('employee_role'), ['employee', 'owner'], true), 403);

        $validated = $request->validate([
            'action' => ['required', 'in:prepare,ready,ship,complete-pickup,complete-delivery,verify-payment,reject-payment'],
        ]);

        if (in_array($validated['action'], ['verify-payment', 'reject-payment'], true)) {
            abort_unless(in_array($order->payment_method, ['transfer', 'qris'], true) && $order->payment_status === 'submitted' && $order->payment_proof_path, 422, 'Belum ada bukti pembayaran yang dapat diverifikasi.');
            $paymentStatus = $validated['action'] === 'verify-payment' ? 'verified' : 'rejected';
            $order->update(['payment_status' => $paymentStatus]);

            $message = $paymentStatus === 'verified' ? 'Pembayaran berhasil diverifikasi.' : 'Bukti ditolak. Pelanggan dapat mengunggah ulang bukti pembayaran yang benar.';

            return redirect()->route($this->ordersIndexRouteName($request), ['selected' => $order->public_id])->with('success', $message);
        }

        $currentStatus = $order->status;
        if (in_array($validated['action'], ['complete-pickup', 'complete-delivery'], true)) {
            $isPickup = $validated['action'] === 'complete-pickup';
            abort_unless(
                $order->fulfillment === ($isPickup ? 'pickup' : 'delivery')
                    && $currentStatus === ($isPickup ? 'Siap diambil' : 'Dikirim'),
                422,
                $isPickup ? 'Pesanan ambil sendiri harus berstatus siap sebelum diselesaikan.' : 'Pesanan harus berstatus dikirim sebelum dikonfirmasi selesai.'
            );
            abort_unless($order->payment_method === 'cash' || $order->payment_status === 'verified', 422, 'Pembayaran non-tunai harus diverifikasi sebelum pesanan diserahkan.');

            $order->update([
                'status' => 'Selesai',
                'payment_status' => $order->payment_method === 'cash' ? 'verified' : $order->payment_status,
            ]);

            return redirect()->route($this->ordersIndexRouteName($request), ['selected' => $order->public_id])->with('success', 'Pesanan ditandai selesai setelah diserahkan kepada pelanggan.');
        }

        if ($validated['action'] === 'prepare') {
            abort_unless($order->payment_method === 'cash' || $order->payment_status === 'verified', 422, 'Verifikasi pembayaran non-tunai sebelum menyiapkan pesanan.');
        }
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

        return redirect()->route($this->ordersIndexRouteName($request), ['selected' => $order->public_id])
            ->with('success', 'Status pesanan diperbarui menjadi '.$nextStatus.'.');
    }

    private function ordersIndexRouteName(Request $request): string
    {
        return $request->session()->get('employee_role') === 'owner' ? 'owner.orders' : 'employee.orders';
    }

    public function paymentProof(Request $request, StoreOrder $order): StreamedResponse
    {
        abort_unless(in_array($request->session()->get('employee_role'), ['employee', 'owner'], true), 403);
        abort_unless($order->payment_proof_path, 404);

        return Storage::disk('local')->response($order->payment_proof_path);
    }
}
