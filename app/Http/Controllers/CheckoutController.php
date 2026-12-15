<?php

namespace App\Http\Controllers;

use App\Models\Melon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private const DELIVERY_FEE = 15000;

    public function show(Request $request): View|RedirectResponse
    {
        $items = $this->cartItems($request);

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('status', 'Keranjang masih kosong. Tambahkan produk sebelum checkout.');
        }

        return view('checkout.index', [
            'items' => $items,
            'totalWeight' => $items->sum('quantity'),
            'subtotal' => $items->sum('subtotal'),
            'deliveryFee' => self::DELIVERY_FEE,
            'pickupFee' => 0,
        ]);
    }

    public function store(Request $request): View|RedirectResponse
    {
        $items = $this->cartItems($request);

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('status', 'Keranjang masih kosong. Tambahkan produk sebelum checkout.');
        }

        foreach ($items as $item) {
            if ($item['quantity'] > $item['melon']->stok_kg) {
                return back()
                    ->withErrors(['stock' => "Stok {$item['melon']->nama} tidak mencukupi untuk jumlah di keranjang."])
                    ->withInput();
            }
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:24', 'regex:/^\+?[0-9][0-9\s()-]{8,22}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'village' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:150'],
            'shipping_method' => ['required', 'in:delivery,pickup'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'whatsapp.regex' => 'Masukkan nomor WhatsApp yang valid.',
        ]);

        $subtotal = $items->sum('subtotal');
        $deliveryFee = $data['shipping_method'] === 'delivery' ? self::DELIVERY_FEE : 0;
        $total = $subtotal + $deliveryFee;
        $shippingLabel = $data['shipping_method'] === 'delivery' ? 'Kirim ke Alamat' : 'Ambil di Greenhouse';
        $reference = 'MG-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));

        $order = [
            'reference' => $reference,
            'name' => $data['name'],
            'whatsapp' => $data['whatsapp'],
            'address' => $data['address'],
            'village' => $data['village'],
            'city' => $data['city'],
            'shipping_label' => $shippingLabel,
            'payment_label' => 'Lewat WhatsApp',
            'status_label' => 'Menunggu Konfirmasi WhatsApp',
            'notes' => $data['notes'] ?? '',
            'items' => $items,
            'totalWeight' => $items->sum('quantity'),
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'total' => $total,
        ];

        $adminNumber = $this->normalizeWhatsAppNumber(
            (string) config('services.whatsapp.admin_number', '')
        );

        return view('checkout.whatsapp', [
            'order' => $order,
            'whatsappUrl' => $adminNumber
                ? 'https://wa.me/'.$adminNumber.'?text='.rawurlencode($this->whatsappMessage($order))
                : null,
        ]);
    }

    private function cartItems(Request $request): Collection
    {
        $cart = $request->session()->get('cart', []);

        if (! is_array($cart) || $cart === []) {
            return collect();
        }

        return Melon::query()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->map(function (Melon $melon) use ($cart): ?array {
                $quantity = filter_var($cart[$melon->id] ?? null, FILTER_VALIDATE_INT);

                if ($quantity === false || $quantity < 1) {
                    return null;
                }

                return [
                    'melon' => $melon,
                    'quantity' => $quantity,
                    'subtotal' => $melon->harga * $quantity,
                    'sku' => sprintf('MG-%04d', $melon->id),
                ];
            })
            ->filter()
            ->values();
    }

    private function normalizeWhatsAppNumber(string $number): ?string
    {
        $number = preg_replace('/\D+/', '', $number) ?? '';

        if (str_starts_with($number, '0')) {
            $number = '62'.substr($number, 1);
        }

        return preg_match('/^[1-9]\d{7,14}$/', $number) ? $number : null;
    }

    private function whatsappMessage(array $order): string
    {
        $lines = [
            'Pesanan Melon Golden',
            'Ref: '.$order['reference'],
            '',
            'Penerima: '.$order['name'],
            'Nomor WhatsApp: '.$order['whatsapp'],
            'Pengiriman: '.$order['shipping_label'],
            'Alamat: '.$order['address'].', '.$order['village'].', '.$order['city'],
            '',
            'Rincian Produk:',
        ];

        foreach ($order['items'] as $item) {
            $lines[] = '- '.$item['melon']->nama.': '.$item['quantity'].' kg x Rp'.number_format($item['melon']->harga, 0, ',', '.').' = Rp'.number_format($item['subtotal'], 0, ',', '.');
        }

        $lines[] = 'Total Berat: '.$order['totalWeight'].' kg';
        $lines[] = 'Subtotal Produk: Rp'.number_format($order['subtotal'], 0, ',', '.');
        $lines[] = 'Ongkos Kirim: Rp'.number_format($order['deliveryFee'], 0, ',', '.');
        $lines[] = 'Total Bayar: Rp'.number_format($order['total'], 0, ',', '.');
        $lines[] = 'Pembayaran: '.$order['payment_label'];
        $lines[] = 'Status: '.$order['status_label'];

        if ($order['notes'] !== '') {
            $lines[] = 'Catatan: '.$order['notes'];
        }

        return implode("\n", $lines);
    }
}
