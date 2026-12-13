<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#22492a">
    <meta name="description" content="Detail {{ $melon->nama }} dari BUMDes Berseri, Desa Kebocoran.">
    <title>{{ $melon->nama }} — Melon Golden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-page font-sans text-copy antialiased">
    <div class="w-full bg-forest-700 px-6 py-2 text-xs text-announcement-text">
        <p class="mx-auto max-w-site">BUMDes Berseri, Desa Kebocoran — Penjualan Resmi Hasil Panen Greenhouse (Eceran &amp; Reseller)</p>
    </div>
    <header class="border-b border-navbar-border bg-brand-surface">
        <nav class="mx-auto flex max-w-site items-center gap-3 px-6 py-3" aria-label="Navigasi utama">
            <a class="flex items-center gap-3 rounded-xl text-forest-700 no-underline transition hover:text-forest-900" href="{{ route('katalog.index') }}" aria-label="Melon Golden, katalog">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-gray-200/80 bg-white p-0 shadow-xs">
                    <img class="h-full w-full scale-logo object-contain" src="{{ asset('images/logo-melon-golden.jpeg') }}" alt="Logo Melon Golden">
                </span>
                <span class="font-baloo text-navbar-brand font-extrabold leading-none tracking-tight text-brand-title">Melon Golden</span>
            </a>
        </nav>
    </header>

    <main class="px-6 py-8">
        <div class="mx-auto max-w-site">
            <a class="inline-flex items-center gap-2 rounded-lg text-sm font-semibold text-forest-700 transition hover:text-forest-900" href="{{ route('katalog.index') }}">
                <span aria-hidden="true">&larr;</span>
                Kembali ke Katalog
            </a>
            <article class="mt-6 grid overflow-hidden rounded-2xl border border-card-border bg-white shadow-sm md:grid-cols-2">
                <div class="relative min-h-72 bg-brand-surface">
                    <img class="h-full min-h-72 w-full object-cover object-center" src="{{ asset(str_starts_with($melon->gambar, 'images/') ? $melon->gambar : 'images/'.$melon->gambar) }}" alt="{{ $melon->nama }} matang di tanaman greenhouse">
                    <span class="absolute left-4 top-4 rounded-full bg-product-badge px-3 py-1 text-xs font-medium text-forest-700">
                        {{ $melon->stok_kg > 0 ? 'Stok Tersedia' : 'Stok Habis' }}
                    </span>
                </div>
                <div class="flex flex-col p-6 md:p-8">
                    <p class="text-sm font-semibold text-forest-700">{{ $melon->jenis }}</p>
                    <h1 class="mt-1 font-display text-2xl font-bold text-product-title">{{ $melon->nama }}</h1>
                    <p class="mt-3 text-sm leading-6 text-product-muted">{{ $melon->deskripsi }}</p>
                    <p class="mt-5 font-bold text-gold-700">
                        <span class="text-2xl">Rp{{ number_format($melon->harga_per_kg, 0, ',', '.') }}</span>
                        <span class="text-xs font-normal text-product-muted">/ kg</span>
                    </p>

                    <h2 class="mt-8 font-display text-lg font-semibold text-forest-700">Spesifikasi Produk</h2>
                    <dl class="mt-3 grid grid-cols-2 gap-4 border-t border-card-border pt-4 text-sm">
                        <div>
                            <dt class="text-muted">Jenis</dt>
                            <dd class="mt-1 font-medium text-copy">{{ $melon->jenis }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Harga per kg</dt>
                            <dd class="mt-1 font-medium text-copy">Rp{{ number_format($melon->harga_per_kg, 0, ',', '.') }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Stok</dt>
                            <dd class="mt-1 font-medium text-copy">{{ $melon->stok_kg }} kg</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Greenhouse</dt>
                            <dd class="mt-1 font-medium text-copy">{{ $melon->greenhouse }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Jadwal panen</dt>
                            <dd class="mt-1 font-medium text-copy">{{ $melon->jadwal_panen?->locale('id')->translatedFormat('d M Y') ?? 'Belum ditentukan' }}</dd>
                        </div>
                        <div>
                            <dt class="text-muted">Kadar Brix</dt>
                            <dd class="mt-1 font-medium text-copy">{{ is_numeric($melon->tingkat_manis) ? number_format((float) $melon->tingkat_manis, 1, ',', '.').'%' : $melon->tingkat_manis }}</dd>
                        </div>
                    </dl>
                </div>
            </article>
        </div>
    </main>

    <footer class="border-t border-footer-border bg-footer px-6 py-5">
        <div class="mx-auto flex max-w-site flex-col items-center justify-between gap-5 sm:flex-row">
            <div>
                <strong class="font-sans text-xl font-normal leading-6 tracking-normal text-footer-heading">Wisata Melon Golden — BUMDes Berseri</strong>
                <p class="mt-1 font-sans text-sm font-normal text-slate-600">Desa Kebocoran, Kec. Kedungbanteng, Banyumas</p>
            </div>
            <p class="text-xs text-muted">2026 BUMDes Berseri Desa Kebocoran</p>
        </div>
    </footer>
</body>
</html>
