<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private const STATUS_LABELS = [
        'pending' => 'Menunggu Konfirmasi',
        'confirmed' => 'Dikonfirmasi',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::in(['all', ...Order::STATUSES])],
            'search' => ['nullable', 'string', 'max:120'],
            'delivery_method' => ['nullable', Rule::in(['all', 'delivery', 'pickup'])],
        ]);
        $statusCounts = Order::query()
            ->select('status', DB::raw('COUNT(*) as aggregate'))
            ->groupBy('status')
            ->pluck('aggregate', 'status');
        $totalOrders = (int) $statusCounts->sum();
        $status = $filters['status'] ?? 'all';
        $deliveryMethod = $filters['delivery_method'] ?? 'all';

        $orders = Order::query()
            ->filterStatus($status)
            ->search($filters['search'] ?? null)
            ->filterDeliveryMethod($deliveryMethod)
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'status' => $status,
            'search' => $filters['search'] ?? '',
            'deliveryMethod' => $deliveryMethod,
            'statuses' => self::STATUS_LABELS,
            'statusCounts' => $statusCounts,
            'totalOrders' => $totalOrders,
            'processingOrders' => (int) ($statusCounts['confirmed'] ?? 0)
                + (int) ($statusCounts['shipped'] ?? 0),
        ]);
    }

    public function confirm(Order $order): RedirectResponse
    {
        DB::transaction(function () use ($order): void {
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan ini tidak lagi menunggu konfirmasi.',
                ]);
            }

            $lockedOrder->update(['status' => 'confirmed']);
        });

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dikonfirmasi.');
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        $order->update(['status' => $data['status']]);

        return redirect()->route('orders.index')->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_whatsapp' => ['required', 'string', 'max:24'],
            'order_summary' => ['required', 'string', 'max:2000'],
            'total_weight_kg' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'delivery_method' => ['required', Rule::in(['delivery', 'pickup'])],
            'total_amount' => ['required', 'string', 'regex:/^\d+(?:\.\d{3})*$/', 'max:20'],
            'status' => ['required', Rule::in(Order::STATUSES)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $normalizedAmount = ltrim(str_replace('.', '', $data['total_amount']), '0');
        $amount = filter_var($normalizedAmount === '' ? '0' : $normalizedAmount, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 0],
        ]);

        if ($amount === false) {
            throw ValidationException::withMessages([
                'total_amount' => 'Total bayar melebihi nilai yang dapat disimpan.',
            ]);
        }

        $data['total_amount'] = $amount;
        $data['shipping_cost'] = $data['delivery_method'] === 'delivery' ? 15000 : 0;

        $order->update($data);

        return redirect()->route('orders.index')->with('success', 'Pesanan pelanggan berhasil diperbarui.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
}
