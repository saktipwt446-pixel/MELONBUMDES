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
        body {
            background-color: #f7f7f0 !important;
            color: #2d3a2e !important;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif !important;
            margin: 0 !important;
            overflow-x: hidden;
        }

        .storefront-topbar {
            background-color: #315c35 !important;
            color: #ffffff !important;
            padding: 0.5rem 1.5rem !important;
            font-size: 0.8125rem !important;
        }

        .storefront-topbar,
        .storefront-topbar p,
        .storefront-topbar a,
        .storefront-topbar span {
            color: #ffffff !important;
            margin: 0 !important;
        }

        .storefront-topbar .site-container {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 0.5rem 1.5rem !important;
        }

        .site-container {
            width: 100% !important;
            max-width: 71.25rem !important;
            margin-inline: auto !important;
            box-sizing: border-box !important;
        }

        header.border-bottom {
            background-color: #ecf0e4 !important;
            border-bottom: 1px solid #d8dfce !important;
            width: 100% !important;
        }

        header nav.site-container {
            display: grid !important;
            grid-template-columns: 1fr auto 1fr !important;
            align-items: center !important;
            gap: 1rem !important;
            padding: 0.75rem 1.5rem !important;
        }

        header nav.site-container > a {
            grid-column: 1 !important;
            justify-self: start !important;
            display: inline-flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 0.75rem !important;
            text-decoration: none !important;
            border: 0 !important;
            background: transparent !important;
        }

        header nav.site-container > div:nth-of-type(1) {
            grid-column: 2 !important;
            justify-self: center !important;
            display: inline-flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: center !important;
            width: auto !important;
            order: 0 !important;
            gap: 1.5rem !important;
            margin: 0 !important;
        }

        header nav.site-container > div:last-child {
            grid-column: 3 !important;
            justify-self: end !important;
            display: inline-flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 0.75rem !important;
            width: auto !important;
        }

        header nav.site-container > div a,
        header nav.site-container > div a:hover,
        header nav.site-container > div a:focus,
        header nav.site-container > div a:active {
            border: 0 !important;
            border-bottom: 2px solid transparent !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            outline: none !important;
            padding: 0.35rem 0.15rem !important;
            text-decoration: none !important;
            white-space: nowrap !important;
        }

        header nav.site-container > div a[href*="/keranjang"],
        header nav.site-container > div a[href*="/keranjang"]:hover,
        header nav.site-container > div a[href*="/keranjang"]:focus,
        header nav.site-container > div a[href*="/keranjang"]:active,
        header nav.site-container > div a:has(.cart-count),
        header nav.site-container > div a:has(.cart-count):hover,
        header nav.site-container > div a:has(.cart-count):focus,
        header nav.site-container > div a:has(.cart-count):active {
            border-bottom: 2px solid #1e3f20 !important;
            color: #1e3f20 !important;
        }

        header nav.site-container button.exit-button {
            border: 1px solid #cfd7c5 !important;
            background-color: #ffffff !important;
            color: #2d3a2e !important;
            border-radius: 0.375rem !important;
            padding: 0.25rem 0.65rem !important;
            font-size: 0.8125rem !important;
            font-weight: 600 !important;
            line-height: 1.25 !important;
            white-space: nowrap !important;
        }

        .brand-logo {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            max-width: 40px !important;
            min-height: 40px !important;
            max-height: 40px !important;
            overflow: hidden !important;
            border-radius: 12px !important;
            background-color: #ffffff !important;
            border: 1px solid #dce0d9 !important;
        }

        .brand-logo img,
        .logo-image-scale {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
            object-fit: contain !important;
            transform: none !important;
        }

        .cart-count {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 20px !important;
            height: 20px !important;
            min-width: 20px !important;
            min-height: 20px !important;
            border-radius: 9999px !important;
            background-color: #7f4f24 !important;
            color: #ffffff !important;
            font-size: 11px !important;
        }

        .cart-page-wrap {
            width: 100%;
            max-width: 71.25rem;
            margin: 0 auto;
            padding: 2rem 1.5rem 3.5rem;
        }

        .cart-header-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .cart-header-row h1 {
            margin: 0;
            color: #243f2b;
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1.25;
        }

        .cart-header-row p {
            margin: 0.3rem 0 0;
            color: #687569;
            font-size: 0.875rem;
        }

        .cart-continue-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.9rem;
            border: 1px solid #d5ddd0;
            border-radius: 0.5rem;
            background-color: #ffffff;
            color: #243f2b;
            font-size: 0.8125rem;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .cart-continue-btn:hover {
            background-color: #f0f4ec;
            color: #1e3f20;
        }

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
            border-collapse: collapse;
            text-align: left;
        }

        .cart-product-thumbnail {
            width: 56px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 8px;
            object-fit: cover;
        }

        .cart-qty-box {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            border: 1px solid #d5ddd0 !important;
            border-radius: 8px !important;
            background-color: #ffffff !important;
            overflow: hidden !important;
        }

        .cart-qty-box form {
            margin: 0 !important;
            display: inline-flex !important;
        }

        .cart-qty-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 30px !important;
            height: 30px !important;
            padding: 0 !important;
            border: 0 !important;
            background-color: #ffffff !important;
            color: #243f2b !important;
            font-size: 0.95rem !important;
            font-weight: 600 !important;
            line-height: 1 !important;
            cursor: pointer !important;
        }

        .cart-qty-btn:hover:not(:disabled) {
            background-color: #ecf1e7 !important;
        }

        .cart-qty-btn:disabled {
            opacity: 0.4 !important;
            cursor: not-allowed !important;
        }

        .cart-qty-val {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 28px !important;
            padding: 0 0.25rem !important;
            font-size: 0.8125rem !important;
            font-weight: 600 !important;
            color: #243f2b !important;
        }

        .cart-delete-form {
            margin: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .cart-delete-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 34px !important;
            height: 34px !important;
            padding: 0 !important;
            border: 1px solid #d5ddd0 !important;
            border-radius: 8px !important;
            background-color: #ffffff !important;
            color: #4b5d4e !important;
            cursor: pointer !important;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease !important;
        }

        .cart-delete-btn:hover {
            background-color: #fef2f2 !important;
            border-color: #fecaca !important;
            color: #b91c1c !important;
        }

        .cart-delete-btn svg {
            display: block !important;
            width: 16px !important;
            height: 16px !important;
            min-width: 16px !important;
            min-height: 16px !important;
            stroke: currentColor !important;
        }

        .cart-summary-card {
            padding: 1.15rem 1.25rem;
            border: 1px solid #e1e7dc;
            border-radius: 0.85rem;
            background-color: #ecf1e7;
        }

        .cart-summary-card h2 {
            margin: 0;
            color: #243f2b;
            font-size: 0.95rem;
            font-weight: 700;
            line-height: 1.3;
        }

        .cart-summary-list {
            margin: 0.85rem 0 0;
            padding: 0;
            font-size: 0.75rem;
        }

        .cart-summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.25rem 0;
        }

        .cart-summary-row dt {
            color: #687569;
            font-weight: 400;
        }

        .cart-summary-row dd {
            margin: 0;
            color: #243f2b;
            font-weight: 600;
        }

        .cart-summary-total {
            margin-top: 0.5rem;
            padding-top: 0.6rem;
            border-top: 1px solid #d5ddd0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .cart-summary-total dt {
            color: #243f2b;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .cart-summary-total dd {
            margin: 0;
            color: #1e3f20;
            font-size: 1.05rem;
            font-weight: 700;
        }

        .cart-checkout-btn {
            display: flex;
            width: 100%;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            margin-top: 0.85rem;
            padding: 0.55rem 0.9rem;
            border-radius: 0.45rem;
            background-color: #4f8538;
            color: #ffffff;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
        }

        .cart-checkout-btn:hover {
            background-color: #41702c;
            color: #ffffff;
        }

        .cart-empty-box {
            width: 100%;
            min-height: 360px;
            padding: 3.5rem 1.5rem;
            border: 1px solid #e1e7dc;
            border-radius: 0.85rem;
            background-color: #ecf1e7;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .cart-empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 9999px;
            background-color: #d7ead7;
            color: #3f7a44;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.1rem;
        }

        .cart-empty-icon svg {
            width: 28px;
            height: 28px;
        }

        .cart-empty-box h2 {
            margin: 0;
            color: #243f2b;
            font-size: 1.125rem;
            font-weight: 700;
            line-height: 1.35;
        }

        .cart-empty-box p {
            margin: 0.5rem auto 1.35rem;
            max-width: 390px;
            color: #687569;
            font-size: 0.85rem;
            line-height: 1.55;
        }

        .cart-catalog-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.6rem 1.25rem;
            border-radius: 0.45rem;
            background-color: #4f8538;
            color: #ffffff;
            font-size: 0.8125rem;
            font-weight: 600;
            text-decoration: none;
        }

        .cart-catalog-btn:hover {
            background-color: #41702c;
            color: #ffffff;
        }

        @media (max-width: 768px) {
            header nav.site-container {
                display: flex !important;
                flex-wrap: wrap !important;
                justify-content: space-between !important;
            }

            header nav.site-container > div:nth-of-type(1) {
                order: 3 !important;
                width: 100% !important;
            }
        }

        @media (max-width: 600px) {
            .cart-page-wrap {
                padding: 1.25rem 1rem 2.5rem;
            }

            .cart-header-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .cart-empty-box {
                padding: 2.5rem 1rem;
                min-height: 300px;
            }
        }

        @media (min-width: 1024px) {
            .cart-layout {
                grid-template-columns: minmax(0, 1.95fr) minmax(245px, 0.72fr);
                gap: 1.25rem;
            }
        }
    </style>
</head>
<body class="d-flex min-vh-100 flex-column bg-page font-sans text-copy">
    @include('components.storefront-header')

    <main class="cart-page-wrap flex-1">
        <div class="cart-header-row">
            <div>
                <h1>Keranjang Belanja</h1>
                <p>Periksa kembali berat pesanan (kg) sebelum melanjutkan ke checkout.</p>
            </div>
            <a class="cart-continue-btn" href="{{ route('katalog.index') }}#catalog">&larr; Lanjut Belanja</a>
        </div>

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
            <section class="cart-empty-box" aria-labelledby="empty-cart-title">
                <div class="cart-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="21" r="1"/>
                        <circle cx="19" cy="21" r="1"/>
                        <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                    </svg>
                </div>
                <h2 id="empty-cart-title">Keranjang Anda masih kosong</h2>
                <p>Belum ada melon di keranjang. Lihat hasil panen segar hari ini, lalu pilih berat yang Anda mau.</p>
                <a class="cart-catalog-btn" href="{{ route('katalog.index') }}#catalog">Lihat Katalog Melon</a>
            </section>
        @else
            <div class="cart-layout">
                <section class="cart-products rounded-xl border border-card-border bg-white" aria-label="Daftar produk di keranjang">
                    <div class="cart-table-scroll">
                        <table class="cart-table">
                            <thead class="border-b border-card-border bg-panel">
                                <tr class="text-xs font-semibold text-muted">
                                    <th class="px-4 py-2.5" scope="col">Produk Melon</th>
                                    <th class="px-3 py-2.5" scope="col">Harga/kg</th>
                                    <th class="px-3 py-2.5 text-center" scope="col">Jumlah (kg)</th>
                                    <th class="px-3 py-2.5" scope="col">Subtotal</th>
                                    <th class="px-3 py-2.5 text-center" scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-card-border">
                                @foreach ($items as $item)
                                    <tr>
                                        <th class="px-4 py-3 text-left font-normal" scope="row">
                                            <div class="flex items-center gap-3">
                                                <img class="cart-product-thumbnail border border-card-border bg-brand-surface" src="{{ $item['melon']->cart_image_url }}" alt="{{ $item['melon']->nama }}" loading="lazy" decoding="async">
                                                <span>
                                                    <span class="block text-xs font-semibold text-forest-700 sm:text-sm">{{ $item['melon']->nama }}</span>
                                                    <span class="mt-0.5 block text-[11px] text-muted">SKU: {{ $item['sku'] }}</span>
                                                </span>
                                            </div>
                                        </th>
                                        <td class="whitespace-nowrap px-3 py-3 text-xs text-copy sm:text-sm">Rp{{ number_format($item['melon']->harga, 0, ',', '.') }}</td>
                                        <td class="px-3 py-3 text-center">
                                            <div class="cart-qty-box">
                                                <form method="POST" action="{{ route('cart.update', $item['melon']) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="quantity" value="{{ max(1, $item['quantity'] - 1) }}">
                                                    <button class="cart-qty-btn" type="submit" aria-label="Kurangi jumlah {{ $item['melon']->nama }}" @disabled($item['quantity'] <= 1)>−</button>
                                                </form>
                                                <span class="cart-qty-val" aria-live="polite">{{ $item['quantity'] }}</span>
                                                <form method="POST" action="{{ route('cart.update', $item['melon']) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="quantity" value="{{ min($item['melon']->stok_kg, $item['quantity'] + 1) }}">
                                                    <button class="cart-qty-btn" type="submit" aria-label="Tambah jumlah {{ $item['melon']->nama }}" @disabled($item['quantity'] >= $item['melon']->stok_kg)>+</button>
                                                </form>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 text-xs font-semibold text-forest-700 sm:text-sm">Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                        <td class="px-3 py-3 text-center">
                                            <form class="cart-delete-form" method="POST" action="{{ route('cart.destroy', $item['melon']) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button class="cart-delete-btn" type="submit" aria-label="Hapus {{ $item['melon']->nama }} dari keranjang" title="Hapus item">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

                <aside class="cart-summary-card" aria-labelledby="cart-summary-title">
                    <h2 id="cart-summary-title">Ringkasan Keranjang</h2>
                    <dl class="cart-summary-list">
                        <div class="cart-summary-row">
                            <dt>Total Berat</dt>
                            <dd>{{ $totalWeight }} kg</dd>
                        </div>
                        <div class="cart-summary-row">
                            <dt>Subtotal Produk</dt>
                            <dd>Rp{{ number_format($total, 0, ',', '.') }}</dd>
                        </div>
                        <div class="cart-summary-total">
                            <dt>Total Sementara</dt>
                            <dd>Rp{{ number_format($total, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                    <a class="cart-checkout-btn" href="{{ route('checkout.show') }}">Lanjut ke Checkout <span aria-hidden="true">→</span></a>
                </aside>
            </div>
        @endif
    </main>

    @include('components.storefront-footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>