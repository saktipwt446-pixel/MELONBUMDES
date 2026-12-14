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
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col bg-page font-sans text-copy antialiased">
    @include('components.storefront-header')

    <main class="w-full flex-1 px-6 py-8">
        <div class="mx-auto max-w-site">
            <h1 class="font-display text-2xl font-bold text-forest-700">Keranjang</h1>

            @if ($items->isEmpty())
                <section class="mt-6 rounded-2xl border border-card-border bg-white p-6 text-sm text-muted">
                    Keranjang Anda masih kosong.
                    <a class="ml-1 font-semibold text-forest-700 underline" href="{{ route('katalog.index') }}#catalog">Lihat katalog melon</a>
                </section>
            @else
                <section class="mt-6 overflow-hidden rounded-2xl border border-card-border bg-white">
                    <ul class="divide-y divide-card-border">
                        @foreach ($items as $item)
                            <li class="flex flex-col gap-2 p-5 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <h2 class="font-semibold text-forest-700">{{ $item['melon']->nama }}</h2>
                                    <p class="mt-1 text-sm text-muted">{{ $item['quantity'] }} kg × Rp{{ number_format($item['melon']->harga_per_kg, 0, ',', '.') }}</p>
                                </div>
                                <p class="font-semibold text-forest-700">Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                            </li>
                        @endforeach
                    </ul>
                    <div class="flex items-center justify-between border-t border-card-border bg-panel px-5 py-4">
                        <span class="font-semibold text-forest-700">Total</span>
                        <strong class="text-lg text-forest-700">Rp{{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                </section>
            @endif
        </div>
    </main>

    @include('components.storefront-footer')
</body>
</html>
