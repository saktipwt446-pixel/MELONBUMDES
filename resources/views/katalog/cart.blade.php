<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#315c35">
    <title>Keranjang — Melon Golden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="d-flex min-vh-100 flex-column bg-page font-sans text-copy">
    @include('components.storefront-header')

    <main class="flex-grow-1 py-4">
        <div class="container">
            <h1 class="font-display fs-4 fw-bold text-forest-700">Keranjang</h1>

            @if ($items->isEmpty())
                <section class="mt-4 rounded-4 border border-card-border bg-white p-4 small text-muted">
                    Keranjang Anda masih kosong.
                    <a class="ms-1 fw-semibold text-forest-700 text-decoration-underline" href="{{ route('katalog.index') }}#catalog">Lihat katalog melon</a>
                </section>
            @else
                <section class="mt-4 overflow-hidden rounded-4 border border-card-border bg-white">
                    <ul class="cart-items list-unstyled mb-0">
                        @foreach ($items as $item)
                            <li class="d-flex flex-column gap-2 p-4 cart-item flex-sm-row flex-sm-wrap align-items-sm-center justify-content-sm-between">
                                <div>
                                    <h2 class="mb-1 fs-6 fw-semibold text-forest-700">{{ $item['melon']->nama }}</h2>
                                    <p class="mb-0 small text-muted">{{ $item['quantity'] }} kg × Rp{{ number_format($item['melon']->harga_per_kg, 0, ',', '.') }}</p>
                                </div>
                                <p class="mb-0 fw-semibold text-forest-700">Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                            </li>
                        @endforeach
                    </ul>
                    <div class="d-flex align-items-center justify-content-between border-top border-card-border bg-panel px-4 py-3">
                        <span class="fw-semibold text-forest-700">Total</span>
                        <strong class="fs-5 text-forest-700">Rp{{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                </section>
            @endif
        </div>
    </main>

    @include('components.storefront-footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
