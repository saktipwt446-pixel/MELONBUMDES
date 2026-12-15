<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#315c35">
    <title>Checkout — Melon Golden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <style>
        body {
            background-color: #f7f7f0 !important;
            color: #2d3a2e !important;
            font-family: Inter, ui-sans-serif, system-ui, sans-serif !important;
        }

        .storefront-topbar {
            background-color: #315c35 !important;
            color: #ffffff !important;
        }

        .storefront-topbar,
        .storefront-topbar p,
        .storefront-topbar a,
        .storefront-topbar span {
            color: #ffffff !important;
        }

        header.border-bottom {
            background-color: #ecf0e4 !important;
            border-color: #d8dfce !important;
        }

        header nav {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 1rem !important;
        }

        header nav > div {
            display: flex !important;
            align-items: center !important;
            width: auto !important;
            gap: 1rem !important;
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
        }

        .brand-logo img,
        .logo-image-scale {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
            max-width: 100% !important;
            max-height: 100% !important;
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
            max-width: 20px !important;
            min-height: 20px !important;
            max-height: 20px !important;
            border-radius: 9999px !important;
            background-color: #7f4f24 !important;
            color: #ffffff !important;
            font-size: 11px !important;
        }

        .checkout-main {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        .checkout-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .checkout-heading h1 {
            margin: 0;
            color: #1e3f20;
            font-size: 1.75rem;
            font-weight: 700;
        }

        .checkout-heading p {
            margin: .25rem 0 0;
            color: #687569;
            font-size: .875rem;
        }

        .checkout-back {
            flex-shrink: 0;
            color: #1e3f20;
            font-size: .8rem;
            font-weight: 600;
            text-decoration: none;
        }

        .checkout-back:hover {
            text-decoration: underline;
        }

        .checkout-alert {
            margin-bottom: 1rem;
            padding: .8rem 1rem;
            border: 1px solid #e7a5a0;
            border-radius: .6rem;
            background: #fff3f1;
            color: #9c2823;
        }

        .checkout-alert strong {
            display: block;
            margin-bottom: .15rem;
            font-size: .9rem;
        }

        .checkout-alert p {
            margin: 0;
            font-size: .75rem;
            line-height: 1.5;
        }

        .checkout-alert .checkout-alert-detail {
            margin-top: .35rem;
            font-weight: 600;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            align-items: start;
            gap: 1.25rem;
        }

        .checkout-panel {
            min-width: 0;
            padding: 1.25rem;
            border: 1px solid #dce3d8;
            border-radius: .85rem;
            background: #e9efe3;
        }

        .checkout-panel h2 {
            margin: 0 0 1rem;
            color: #1e3f20;
            font-size: 1rem;
            font-weight: 700;
        }

        .checkout-fields {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
        }

        .checkout-field {
            min-width: 0;
        }

        .checkout-field-full {
            grid-column: 1 / -1;
        }

        .checkout-field label,
        .checkout-field-label {
            display: block;
            margin-bottom: .35rem;
            color: #243f2b;
            font-size: .75rem;
            font-weight: 700;
        }

        .checkout-control {
            display: block;
            width: 100%;
            min-height: 40px;
            padding: .6rem .75rem;
            border: 1px solid #d5ddd0;
            border-radius: .5rem;
            background: #fff;
            color: #24352a;
            font: inherit;
            font-size: .8rem;
        }

        textarea.checkout-control {
            min-height: 74px;
            resize: vertical;
        }

        .checkout-control:focus-visible {
            border-color: #315c35;
            outline: 3px solid rgba(49, 92, 53, .18);
            outline-offset: 1px;
        }

        .checkout-control[aria-invalid="true"] {
            border-color: #d14343;
        }

        .checkout-error {
            margin: .3rem 0 0;
            color: #b42318;
            font-size: .7rem;
            line-height: 1.4;
        }

        .checkout-shipping {
            grid-column: 1 / -1;
        }

        .checkout-shipping-options {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: .55rem;
        }

        .checkout-shipping-option {
            display: flex;
            align-items: flex-start;
            gap: .55rem;
            min-height: 56px;
            padding: .65rem .75rem;
            border: 1px solid #d5ddd0;
            border-radius: .55rem;
            background: #fff;
            cursor: pointer;
        }

        .checkout-shipping-option:has(input:checked) {
            border-color: #4e8235;
            background: #f5faf2;
        }

        .checkout-shipping.has-error .checkout-shipping-option {
            border-color: #d14343;
        }

        .checkout-shipping-option input {
            flex: 0 0 auto;
            margin: .15rem 0 0;
            accent-color: #4e8235;
        }

        .checkout-shipping-option span {
            display: block;
            color: #243f2b;
            font-size: .75rem;
            font-weight: 700;
        }

        .checkout-shipping-option small {
            display: block;
            margin-top: .15rem;
            color: #687569;
            font-size: .65rem;
            font-weight: 400;
            line-height: 1.4;
        }

        .checkout-summary {
            background: #e9efe3;
        }

        .checkout-summary-list {
            display: grid;
            gap: .9rem;
            margin: 0;
            font-size: .8rem;
        }

        .checkout-summary-row {
            display: flex;
            justify-content: space-between;
            gap: .75rem;
        }

        .checkout-summary-row dt {
            color: #687569;
        }

        .checkout-summary-row dd {
            margin: 0;
            color: #1e3f20;
            font-weight: 600;
            text-align: right;
        }

        .checkout-summary-total {
            padding-top: .85rem;
            border-top: 1px solid #d4ddd0;
        }

        .checkout-summary-total dt {
            color: #1e3f20;
            font-weight: 700;
        }

        .checkout-summary-total dd {
            font-size: 1.1rem;
            font-weight: 800;
        }

        .checkout-submit {
            width: 100%;
            margin-top: 1.1rem;
            padding: .75rem 1rem;
            border: 0;
            border-radius: .5rem;
            background: #4e8235;
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: .8rem;
            font-weight: 700;
        }

        .checkout-submit:hover {
            background: #3f732b;
        }

        .checkout-submit:focus-visible,
        .checkout-back:focus-visible {
            outline: 3px solid #d4a017;
            outline-offset: 3px;
        }

        .checkout-summary-note {
            margin: .65rem 0 0;
            color: #687569;
            font-size: .68rem;
            line-height: 1.5;
        }

        @media (min-width: 600px) {
            .checkout-fields {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .checkout-shipping-options {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 920px) {
            .checkout-layout {
                grid-template-columns: minmax(0, 1.8fr) minmax(260px, .9fr);
                gap: 1.5rem;
            }

            .checkout-summary {
                position: sticky;
                top: 1rem;
            }
        }

        @media (max-width: 520px) {
            .checkout-main {
                padding: 1.4rem 1rem 2rem;
            }

            .checkout-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .checkout-panel {
                padding: 1rem;
            }
        }
    </style>
</head>
<body class="d-flex min-vh-100 flex-column bg-page font-sans text-copy">
    @include('components.storefront-header')

    <main class="checkout-main flex-grow-1">
        <header class="checkout-heading">
            <div>
                <h1>Checkout</h1>
                <p>Lengkapi data penerima dan pengiriman. Pemesanan dan pembayaran dilanjutkan lewat WhatsApp admin BUMDes.</p>
            </div>
            <a class="checkout-back" href="{{ route('cart.index') }}">← Kembali ke Keranjang</a>
        </header>

        @if ($errors->any())
            <div class="checkout-alert" role="alert" aria-labelledby="checkout-alert-title">
                <strong id="checkout-alert-title">Belum bisa lanjut ke WhatsApp</strong>
                <p>Data belum lengkap atau tidak valid. Periksa isian bertanda merah, lalu coba lagi.</p>
                @error('stock')
                    <p class="checkout-alert-detail">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form" data-subtotal="{{ (int) $subtotal }}">
            @csrf
            <div class="checkout-layout">
                <section class="checkout-panel" aria-labelledby="recipient-heading">
                    <h2 id="recipient-heading">Data Penerima</h2>
                    <div class="checkout-fields">
                        <div class="checkout-field">
                            <label for="checkout-name">Nama Lengkap</label>
                            <input
                                class="checkout-control"
                                id="checkout-name"
                                name="name"
                                type="text"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Tri Wahyudi"
                                autocomplete="name"
                                required
                                @error('name') aria-invalid="true" aria-describedby="checkout-name-error" @enderror
                            >
                            @error('name')
                                <p class="checkout-error" id="checkout-name-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="checkout-field">
                            <label for="checkout-whatsapp">Nomor WhatsApp</label>
                            <input
                                class="checkout-control"
                                id="checkout-whatsapp"
                                name="whatsapp"
                                type="tel"
                                value="{{ old('whatsapp') }}"
                                placeholder="Contoh: 0812 3456 7890"
                                autocomplete="tel"
                                inputmode="tel"
                                required
                                @error('whatsapp') aria-invalid="true" aria-describedby="checkout-whatsapp-error" @enderror
                            >
                            @error('whatsapp')
                                <p class="checkout-error" id="checkout-whatsapp-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="checkout-field checkout-field-full">
                            <label for="checkout-address">Alamat Lengkap</label>
                            <textarea
                                class="checkout-control"
                                id="checkout-address"
                                name="address"
                                rows="3"
                                placeholder="Nama jalan, RT/RW, nomor rumah, patokan"
                                autocomplete="street-address"
                                required
                                @error('address') aria-invalid="true" aria-describedby="checkout-address-error" @enderror
                            >{{ old('address') }}</textarea>
                            @error('address')
                                <p class="checkout-error" id="checkout-address-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="checkout-field">
                            <label for="checkout-village">Desa / Kecamatan</label>
                            <input
                                class="checkout-control"
                                id="checkout-village"
                                name="village"
                                type="text"
                                value="{{ old('village') }}"
                                placeholder="Contoh: Kebocoran, Kedungbanteng"
                                required
                                @error('village') aria-invalid="true" aria-describedby="checkout-village-error" @enderror
                            >
                            @error('village')
                                <p class="checkout-error" id="checkout-village-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="checkout-field">
                            <label for="checkout-city">Kota / Kabupaten</label>
                            <input
                                class="checkout-control"
                                id="checkout-city"
                                name="city"
                                type="text"
                                value="{{ old('city') }}"
                                placeholder="Contoh: Banyumas"
                                required
                                @error('city') aria-invalid="true" aria-describedby="checkout-city-error" @enderror
                            >
                            @error('city')
                                <p class="checkout-error" id="checkout-city-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <fieldset class="checkout-field checkout-shipping @error('shipping_method') has-error @enderror" style="padding: 0; border: 0; margin: 0;" @error('shipping_method') aria-invalid="true" aria-describedby="checkout-shipping-error" @enderror>
                            <legend class="checkout-field-label">Metode Pengiriman</legend>
                            <div class="checkout-shipping-options">
                                <label class="checkout-shipping-option">
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="delivery"
                                        data-shipping-fee="{{ $deliveryFee }}"
                                        @checked(old('shipping_method', 'delivery') === 'delivery')
                                        required
                                    >
                                    <span>Kirim ke Alamat<small>Diantar kurir BUMDes, estimasi 1 hari • Rp{{ number_format($deliveryFee, 0, ',', '.') }}</small></span>
                                </label>
                                <label class="checkout-shipping-option">
                                    <input
                                        type="radio"
                                        name="shipping_method"
                                        value="pickup"
                                        data-shipping-fee="{{ $pickupFee }}"
                                        @checked(old('shipping_method', 'delivery') === 'pickup')
                                    >
                                    <span>Ambil di Greenhouse<small>Gratis, ambil sendiri di Desa Kebocoran</small></span>
                                </label>
                            </div>
                            @error('shipping_method')
                                <p class="checkout-error" id="checkout-shipping-error">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <div class="checkout-field checkout-field-full">
                            <label for="checkout-notes">Catatan Pesanan <span style="font-weight: 400;">(opsional)</span></label>
                            <textarea
                                class="checkout-control"
                                id="checkout-notes"
                                name="notes"
                                rows="3"
                                placeholder="Contoh: Mohon pilih melon yang matang sempurna."
                                @error('notes') aria-invalid="true" aria-describedby="checkout-notes-error" @enderror
                            >{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="checkout-error" id="checkout-notes-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <aside class="checkout-panel checkout-summary" aria-labelledby="order-summary-heading">
                    <h2 id="order-summary-heading">Ringkasan Pesanan</h2>
                    <dl class="checkout-summary-list">
                        <div class="checkout-summary-row">
                            <dt>Total Berat</dt>
                            <dd>{{ $totalWeight }} kg</dd>
                        </div>
                        <div class="checkout-summary-row">
                            <dt>Subtotal Produk</dt>
                            <dd>Rp{{ number_format($subtotal, 0, ',', '.') }}</dd>
                        </div>
                        <div class="checkout-summary-row">
                            <dt>Ongkos Kirim</dt>
                            <dd id="checkout-shipping-fee">Rp{{ number_format(old('shipping_method') === 'pickup' ? $pickupFee : $deliveryFee, 0, ',', '.') }}</dd>
                        </div>
                        <div class="checkout-summary-row checkout-summary-total">
                            <dt>Total Bayar</dt>
                            <dd id="checkout-total" aria-live="polite">Rp{{ number_format($subtotal + (old('shipping_method') === 'pickup' ? $pickupFee : $deliveryFee), 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                    <button class="checkout-submit" type="submit">Pesan via WhatsApp <span aria-hidden="true">→</span></button>
                    <p class="checkout-summary-note">Rincian pesanan dan pembayaran akan dikonfirmasi langsung oleh admin BUMDes melalui WhatsApp.</p>
                </aside>
            </div>
        </form>
    </main>

    @include('components.storefront-footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (() => {
            const form = document.getElementById('checkout-form');
            const shippingOutput = document.getElementById('checkout-shipping-fee');
            const totalOutput = document.getElementById('checkout-total');
            const subtotal = form ? Number(form.dataset.subtotal) || 0 : 0;
            const formatRupiah = (amount) => `Rp${new Intl.NumberFormat('id-ID').format(amount)}`;

            if (!form || !shippingOutput || !totalOutput) {
                return;
            }

            form.querySelectorAll('input[name="shipping_method"]').forEach((input) => {
                input.addEventListener('change', () => {
                    const fee = Number(input.dataset.shippingFee) || 0;
                    shippingOutput.textContent = formatRupiah(fee);
                    totalOutput.textContent = formatRupiah(subtotal + fee);
                });
            });
        })();
    </script>
</body>
</html>