<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#315c35">
    <title>Keranjang Belanja — Melon Golden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    @vite(['resources/css/app.css'])
    <style>
        .cart-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            align-items: start;
            gap: 1.25rem;
        }

        .cart-products {
            min-width: 0;
            overflow: hidden;
        }

        .cart-table-scroll {
            overflow-x: auto;
        }

        .cart-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
            text-align: left;
        }

        .cart-product-thumbnail {
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            border-radius: 8px;
            object-fit: cover;
        }

        .empty-cart-state {
            display: flex;
            justify-content: center;
            padding: 2.5rem 1.5rem;
            border: 1px solid #dae0d0;
            border-radius: 1rem;
            background: #ecefe3;
            text-align: center;
        }

        .empty-cart-content {
            width: 100%;
            max-width: 28rem;
        }

        .empty-cart-icon-wrap {
            display: grid;
            width: 64px;
            height: 64px;
            max-width: 64px;
            max-height: 64px;
            margin: 0 auto 1rem;
            place-items: center;
            border-radius: 50%;
            background: #dcebd7;
            color: #1e3f20;
        }

        .empty-cart-icon {
            display: block;
            width: 40px;
            height: 40px;
            max-width: 64px;
            max-height: 64px;
        }

        @media (max-height: 620px) {
            .empty-cart-state {
                padding-top: 1.5rem;
                padding-bottom: 1.5rem;
            }
        }

        @media (min-width: 1024px) {
            .cart-layout {
                grid-template-columns: minmax(0, 1.8fr) minmax(260px, 0.8fr);
                gap: 1.5rem;
            }
        }
    </style>
</head>
<body class="d-flex min-vh-100 flex-column bg-page font-sans text-copy">
    @include('components.storefront-header')

    <main class="w-full flex-1 px-4 py-6 sm:px-6 sm:py-8">
        <div class="mx-auto max-w-site">
            <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="font-display text-2xl font-bold text-forest-700 sm:text-3xl">Keranjang Belanja</h1>
                    <p class="mt-1 text-sm text-muted">Periksa kembali berat pesanan (kg) sebelum melanjutkan ke checkout.</p>
                </div>
                <a class="inline-flex min-h-10 items-center justify-center gap-1.5 self-start rounded-lg border border-field-border bg-white px-4 py-2 text-sm font-semibold text-forest-700 transition hover:border-forest-700 hover:bg-panel focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700 sm:self-auto" href="{{ route('katalog.index') }}#catalog">
                    <span aria-hidden="true">+</span>
                    Lanjut Belanja
                </a>
            </header>

            @if (session('status'))
                <p class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">{{ session('status') }}</p>
            @endif

            @error('cart')
                <p class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror
            @error('quantity')
                <p class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ $message }}</p>
            @enderror

            @if ($items->isEmpty())
                <section class="empty-cart-state" aria-labelledby="empty-cart-title">
                    <div class="empty-cart-content">
                        <span class="empty-cart-icon-wrap">
                            <svg class="empty-cart-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 3h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 1.9-1.4L22 8H6"/>
                                <circle cx="10" cy="20" r="1"/>
                                <circle cx="18" cy="20" r="1"/>
                            </svg>
                        </span>
                        <h2 class="font-display text-lg font-bold text-forest-700" id="empty-cart-title">Keranjang Anda masih kosong</h2>
                        <p class="mt-2 text-sm leading-5 text-muted">Belum ada melon di keranjang. Lihat hasil panen segar hari ini, lalu pilih berat yang Anda mau.</p>
                        <a class="mt-4 inline-flex items-center justify-center rounded-lg bg-forest-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-forest-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700" href="{{ route('katalog.index') }}#catalog">Lihat Katalog Melon</a>
                    </div>
                </section>
            @else
                <div class="cart-layout">
                    <section class="cart-products rounded-xl border border-card-border bg-white" aria-label="Daftar produk di keranjang">
                        <div class="cart-table-scroll">
                            <table class="cart-table">
                                <thead class="border-b border-card-border bg-panel">
                                    <tr class="text-xs font-semibold text-muted">
                                        <th class="px-4 py-3" scope="col">Produk Melon</th>
                                        <th class="px-3 py-3" scope="col">Harga/kg</th>
                                        <th class="px-3 py-3 text-center" scope="col">Jumlah (kg)</th>
                                        <th class="px-3 py-3" scope="col">Subtotal</th>
                                        <th class="px-3 py-3 text-center" scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-card-border">
                                    @foreach ($items as $item)
                                        <tr>
                                            <th class="px-4 py-4 text-left font-normal" scope="row">
                                                <div class="flex min-w-56 items-center gap-3">
                                                    <img class="cart-product-thumbnail border border-card-border bg-brand-surface" src="{{ $item['melon']->image_url }}" alt="{{ $item['melon']->nama }}" loading="lazy" decoding="async">
                                                    <span>
                                                        <span class="block text-sm font-semibold text-forest-700">{{ $item['melon']->nama }}</span>
                                                        <span class="mt-1 block text-xs text-muted">SKU: {{ $item['sku'] }}</span>
                                                    </span>
                                                </div>
                                            </th>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-copy">Rp{{ number_format($item['melon']->harga, 0, ',', '.') }}</td>
                                            <td class="px-3 py-4">
                                                <div class="mx-auto flex w-fit items-center overflow-hidden rounded-lg border border-field-border bg-white">
                                                    <form method="POST" action="{{ route('cart.update', $item['melon']) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}">
                                                        <button class="grid size-9 place-items-center text-base font-semibold text-forest-700 transition hover:bg-panel disabled:cursor-not-allowed disabled:opacity-40" type="submit" aria-label="Kurangi jumlah {{ $item['melon']->nama }}" @disabled($item['quantity'] <= 1)>−</button>
                                                    </form>
                                                    <span class="min-w-9 text-center text-sm font-semibold text-forest-700" aria-live="polite">{{ $item['quantity'] }}</span>
                                                    <form method="POST" action="{{ route('cart.update', $item['melon']) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="quantity" value="{{ min($item['melon']->stok_kg, $item['quantity'] + 1) }}">
                                                        <button class="grid size-9 place-items-center text-base font-semibold text-forest-700 transition hover:bg-panel disabled:cursor-not-allowed disabled:opacity-40" type="submit" aria-label="Tambah jumlah {{ $item['melon']->nama }}" @disabled($item['quantity'] >= $item['melon']->stok_kg)>+</button>
                                                    </form>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-forest-700">Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                            <td class="px-3 py-4 text-center">
                                                <form method="POST" action="{{ route('cart.destroy', $item['melon']) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="inline-grid size-9 place-items-center rounded-lg text-muted transition hover:bg-red-50 hover:text-red-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700" type="submit" aria-label="Hapus {{ $item['melon']->nama }} dari keranjang">
                                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                            <path d="M3 6h18"/>
                                                            <path d="M8 6V4h8v2"/>
                                                            <path d="m19 6-1 14H6L5 6"/>
                                                            <path d="M10 11v5m4-5v5"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <aside class="rounded-xl border border-card-border bg-panel p-5 sm:p-6" aria-labelledby="cart-summary-title">
                        <h2 class="font-display text-base font-bold text-forest-700" id="cart-summary-title">Ringkasan Keranjang</h2>
                        <dl class="mt-5 space-y-4 text-sm">
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-muted">Total Berat</dt>
                                <dd class="font-semibold text-forest-700">{{ $totalWeight }} kg</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-muted">Subtotal Produk</dt>
                                <dd class="font-semibold text-forest-700">Rp{{ number_format($total, 0, ',', '.') }}</dd>
                            </div>
                            <div class="border-t border-panel-border pt-4">
                                <div class="flex items-center justify-between gap-4">
                                    <dt class="font-semibold text-forest-700">Total Sementara</dt>
                                    <dd class="text-lg font-bold text-forest-700">Rp{{ number_format($total, 0, ',', '.') }}</dd>
                                </div>
                            </div>
                        </dl>
                        <a class="mt-5 flex w-full items-center justify-center gap-2 rounded-lg bg-forest-700 px-4 py-3 text-sm font-bold text-white transition hover:bg-forest-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700" href="{{ route('checkout.show') }}">Lanjut ke Checkout <span aria-hidden="true">→</span></a>
                    </aside>
                </div>
            @endif
        </div>
    </main>

    @include('components.storefront-footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>