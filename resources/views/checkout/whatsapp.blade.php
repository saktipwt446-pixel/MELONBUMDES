<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#315c35">
    <title>Lanjutkan Pesanan ke WhatsApp — Melon Golden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body {
            background-color: #f7f7f0 !important;
            color: #2d3a2e !important;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif !important;
            margin: 0 !important;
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
        }

        header.border-bottom {
            background-color: #ecf0e4 !important;
            border-bottom: 1px solid #d8dfce !important;
        }

        header nav.site-container {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 1rem !important;
            padding: 0.75rem 1.5rem !important;
        }

        header nav.site-container > a {
            display: inline-flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 0.75rem !important;
            flex-shrink: 0 !important;
            text-decoration: none !important;
            border: 0 !important;
            background: transparent !important;
        }

        header nav.site-container > div {
            display: inline-flex !important;
            flex-direction: row !important;
            align-items: center !important;
            width: auto !important;
            flex-shrink: 0 !important;
            order: 0 !important;
            gap: 1.25rem !important;
        }

        header nav.site-container > div a {
            border-top: 0 !important;
            border-left: 0 !important;
            border-right: 0 !important;
            border-bottom-style: solid !important;
            border-bottom-width: 2px !important;
            background: transparent !important;
            box-shadow: none !important;
            padding-left: 0.25rem !important;
            padding-right: 0.25rem !important;
        }

        header nav.site-container > div a.store-nav-inactive,
        header nav.site-container > div a.store-nav-inactive:hover,
        header nav.site-container > div a.store-nav-inactive:focus,
        header nav.site-container > div a.store-nav-inactive:active {
            border-bottom-color: transparent !important;
        }

        header nav.site-container > div a.store-nav-active,
        header nav.site-container > div a.store-nav-active:hover,
        header nav.site-container > div a.store-nav-active:focus,
        header nav.site-container > div a.store-nav-active:active {
            border-bottom-color: #1e3f20 !important;
        }

        header nav.site-container > div:last-child {
            gap: 0.75rem !important;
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

        @media (max-width: 640px) {
            header nav.site-container {
                flex-wrap: wrap !important;
            }

            header nav.site-container > div:nth-of-type(1) {
                order: 3 !important;
                width: 100% !important;
                justify-content: center !important;
            }
        }

        .whatsapp-main {
            display: grid;
            flex: 1;
            place-items: center;
            width: 100%;
            padding: 2rem 1rem;
        }

        .whatsapp-card {
            width: 100%;
            max-width: 640px;
            padding: 2rem;
            border: 1px solid #dce3d8;
            border-radius: 1rem;
            background: #e9efe3;
            text-align: center;
            box-shadow: 0 4px 14px rgba(27, 67, 50, .06);
        }

        .whatsapp-success-icon {
            display: grid;
            width: 56px;
            height: 56px;
            margin: 0 auto 1rem;
            place-items: center;
            border-radius: 50%;
            background: #4e8a43;
            color: #fff;
        }

        .whatsapp-success-icon svg {
            width: 30px;
            height: 30px;
        }

        .whatsapp-card h1 {
            margin: 0;
            color: #194533;
            font-size: 1.45rem;
            font-weight: 700;
            line-height: 1.3;
        }

        .whatsapp-intro {
            margin: .55rem auto 1rem;
            max-width: 500px;
            color: #687569;
            font-size: .8rem;
            line-height: 1.55;
        }

        .whatsapp-details {
            margin: 0;
            padding: 1rem;
            border-radius: .65rem;
            background: #fff;
            text-align: left;
        }

        .whatsapp-detail-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            padding: .45rem 0;
            font-size: .78rem;
        }

        .whatsapp-detail-row dt {
            color: #687569;
        }

        .whatsapp-detail-row dd {
            margin: 0;
            color: #243f2b;
            font-weight: 700;
            text-align: right;
        }

        .whatsapp-status {
            display: inline-block;
            padding: .2rem .55rem;
            border-radius: 999px;
            background: #fff1cf;
            color: #8a5a00;
            font-size: .68rem;
        }

        .whatsapp-total {
            margin-top: .35rem;
            padding-top: .8rem;
            border-top: 1px solid #e3e8df;
        }

        .whatsapp-total dd {
            color: #194533;
            font-size: 1.2rem;
        }

        .whatsapp-order-address {
            margin: .8rem 0;
            color: #687569;
            font-size: .7rem;
            line-height: 1.5;
        }

        .whatsapp-admin-note {
            margin: 0 0 1rem;
            color: #687569;
            font-size: .68rem;
            line-height: 1.5;
        }

        .whatsapp-actions {
            display: grid;
            gap: .6rem;
        }

        .whatsapp-action {
            display: flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .7rem 1rem;
            border: 0;
            border-radius: .55rem;
            background: #4e8235;
            color: #fff;
            font: inherit;
            font-size: .8rem;
            font-weight: 700;
            text-decoration: none;
            transition: background-color .15s ease;
        }

        .whatsapp-action:hover {
            background: #3f732b;
            color: #fff;
        }

        .whatsapp-action:focus-visible {
            outline: 3px solid #d4a017;
            outline-offset: 3px;
        }

        .whatsapp-action-disabled {
            cursor: not-allowed;
            opacity: .6;
        }

        .whatsapp-config-note {
            margin: .65rem 0 0;
            color: #8a4b08;
            font-size: .7rem;
            line-height: 1.5;
        }

        @media (max-width: 520px) {
            .whatsapp-card {
                padding: 1.25rem 1rem;
            }

            .whatsapp-card h1 {
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-page font-sans text-copy antialiased">
    @include('components.storefront-header')

    <main class="whatsapp-main">
        <section class="whatsapp-card" aria-labelledby="whatsapp-title">
            <span class="whatsapp-success-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m5 12 4 4L19 6"/>
                </svg>
            </span>
            <h1 id="whatsapp-title">Lanjutkan Pesanan ke WhatsApp</h1>
            <p class="whatsapp-intro">Terima kasih, {{ $order['name'] }}! Pesanan Anda sudah siap. Kirim detail pesanan ke WhatsApp admin BUMDes untuk konfirmasi stok, ongkos kirim, dan pembayaran.</p>

            <dl class="whatsapp-details">
                <div class="whatsapp-detail-row">
                    <dt>Nomor Pesanan</dt>
                    <dd>{{ $order['reference'] }}</dd>
                </div>
                <div class="whatsapp-detail-row">
                    <dt>Penerima</dt>
                    <dd>{{ $order['name'] }}</dd>
                </div>
                <div class="whatsapp-detail-row">
                    <dt>Pengiriman</dt>
                    <dd>{{ $order['shipping_label'] }}</dd>
                </div>
                <div class="whatsapp-detail-row">
                    <dt>Pembayaran</dt>
                    <dd>{{ $order['payment_label'] }}</dd>
                </div>
                <div class="whatsapp-detail-row">
                    <dt>Status</dt>
                    <dd><span class="whatsapp-status">{{ $order['status_label'] }}</span></dd>
                </div>
                <div class="whatsapp-detail-row whatsapp-total">
                    <dt>Estimasi Total</dt>
                    <dd>Rp{{ number_format($order['total'], 0, ',', '.') }}</dd>
                </div>
            </dl>

            <p class="whatsapp-order-address">
                {{ $order['address'] }}, {{ $order['village'] }}, {{ $order['city'] }}
                @if ($order['notes'] !== '')
                    <br>Catatan: {{ $order['notes'] }}
                @endif
            </p>
            <p class="whatsapp-admin-note">Detail pesanan dan pembayaran akan dikonfirmasi admin melalui WhatsApp.</p>

            <div class="whatsapp-actions">
                @if ($whatsappUrl)
                    <a class="whatsapp-action" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                        Chat Admin via WhatsApp <span aria-hidden="true">→</span>
                    </a>
                @else
                    <button class="whatsapp-action whatsapp-action-disabled" type="button" disabled>Chat Admin via WhatsApp</button>
                    <p class="whatsapp-config-note">Nomor WhatsApp admin belum dikonfigurasi. Atur <code>WHATSAPP_ADMIN_NUMBER</code> dalam environment aplikasi.</p>
                @endif
                <a class="whatsapp-action" href="{{ route('katalog.index') }}">Kembali ke Katalog <span aria-hidden="true">→</span></a>
            </div>
        </section>
    </main>

    @include('components.storefront-footer')
</body>
</html>