<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#315c35">
    <meta name="description" content="Pesan melon premium Golden Aroma dan Honey Globe hasil panen greenhouse Desa Kebocoran.">
    <title>Melon Golden — Katalog &amp; Jadwal Panen</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-page font-sans text-copy antialiased">
    <div class="w-full bg-forest-700 px-6 py-2 text-xs text-announcement-text">
        <div class="mx-auto flex max-w-site flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
            <p>BUMDes Berseri, Desa Kebocoran — Penjualan Resmi Hasil Panen Greenhouse (Eceran &amp; Reseller)</p>
            <p class="shrink-0">Layanan Pengiriman: Senin–Minggu 08.00–16.00 WIB</p>
        </div>
    </div>

    <header class="border-b border-navbar-border bg-brand-surface">
        <nav class="mx-auto flex max-w-site flex-wrap items-center justify-between gap-x-6 gap-y-3 px-6 py-3" aria-label="Navigasi utama">
            <a class="flex items-center gap-3 rounded-xl text-forest-700 no-underline transition hover:text-forest-900" href="/" aria-label="Melon Golden, halaman utama">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-gray-200/80 bg-white p-0 shadow-xs">
                    <img class="h-full w-full scale-logo object-contain" src="{{ asset('images/logo-melon-golden.jpeg') }}" alt="Logo Melon Golden">
                </span>
                <span class="font-baloo text-navbar-brand font-extrabold leading-none tracking-tight text-brand-title">Melon Golden</span>
            </a>

            <div class="order-3 flex w-full items-center justify-center gap-6 sm:order-0 sm:w-auto">
                <a class="border-b-2 border-forest-700 px-1 py-2 text-sm font-bold text-forest-700 transition hover:text-forest-900" href="{{ route('katalog.index') }}#catalog">Katalog Melon</a>
                <button class="inline-flex items-center gap-2 rounded-lg px-1 py-2 text-sm font-bold text-copy transition hover:text-forest-700" type="button" id="cartButton" aria-label="Keranjang, 0 produk">
                    Keranjang
                    <span class="grid size-5 place-items-center rounded-full bg-gold-500 text-micro font-semibold text-white" id="cartBadge">0</span>
                </button>
            </div>

            <div class="flex items-center gap-3 text-sm">
                <span>Halo, <strong class="font-display font-semibold text-forest-800">Tri Wahyudi</strong></span>
                <a class="rounded-lg border border-exit-border bg-white px-3 py-2 font-semibold text-copy transition hover:border-forest-700 hover:bg-forest-700 hover:text-white" href="#catalog">Keluar</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="px-6 pb-8 pt-8" aria-labelledby="hero-title">
            <div class="mx-auto grid h-65 max-w-site grid-cols-1 grid-rows-1 overflow-hidden rounded-2xl bg-forest-800 md:h-70">
                <img class="col-start-1 row-start-1 h-full min-h-0 w-full object-cover" src="{{ asset('images/hero-greenhouse.png') }}" alt="Tanaman melon tumbuh di dalam greenhouse Desa Kebocoran" fetchpriority="high">
                <div class="col-start-1 row-start-1 bg-hero-overlay"></div>
                <div class="col-start-1 row-start-1 flex items-center px-6 py-8 md:px-10">
                    <div class="max-w-2xl">
                        <p class="mb-5 inline-flex items-center gap-2 rounded-full bg-hero-badge px-3.5 py-1.5 text-badge font-semibold leading-none text-hero-badge-text">
                            <svg class="h-4 w-4 shrink-0 text-hero-badge-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                            Panen Langsung Greenhouse Desa Kebocoran
                        </p>
                        <h1 class="font-display text-3xl font-bold leading-tight text-white sm:text-4xl">Melon Premium Segar Siap Kirim dari Kebun Hidroponik</h1>
                        <p class="mt-4 max-w-lg text-sm leading-6 text-hero-subtitle md:text-base">Pesan hasil panen Golden Aroma dan Honey Globe dengan timbangan akurat per kilogram.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="px-6 pb-8" aria-labelledby="schedule-title">
            <div class="mx-auto grid max-w-site grid-cols-1 items-center gap-4 rounded-xl border border-panel-border bg-panel p-4 md:grid-cols-harvest md:px-6">
                <div>
                    <h2 class="font-display text-sm font-semibold text-forest-700" id="schedule-title">Jadwal panen aktif</h2>
                    <p class="mt-1 flex items-center gap-1.5 text-xs font-medium text-success">
                        <span class="size-2 rounded-full bg-success" aria-hidden="true"></span>
                        Panen berjalan
                    </p>
                </div>
                @foreach ($scheduleMelons as $melon)
                <article class="flex min-h-17.5 items-center justify-between gap-4 rounded-lg border border-field-border bg-white px-4 py-3">
                        <div>
                            <h3 class="font-display text-sm font-medium text-forest-700">{{ $melon->greenhouse }} — {{ $melon->jenis }}</h3>
                            <p class="mt-1 text-xs text-muted">{{ $melon->jadwal_panen?->locale('id')->translatedFormat('d M Y') ?? 'Jadwal belum ditentukan' }} • {{ is_numeric($melon->tingkat_manis) ? 'Brix '.number_format((float) $melon->tingkat_manis, 1, ',', '.').'%' : $melon->tingkat_manis }}</p>
                        </div>
                        <strong class="shrink-0 text-sm font-bold text-muted">{{ $melon->stok_kg }} kg</strong>
                </article>
                @endforeach
            </div>
        </section>

        <section class="px-6 pb-8" aria-label="Filter katalog melon">
            <form class="mx-auto grid max-w-site grid-cols-1 items-end gap-3 rounded-2xl border border-panel-border bg-panel p-5 shadow-filter md:grid-cols-filter-actions" id="filterForm" method="GET" action="{{ route('katalog.index') }}">
                <label class="grid gap-2 text-xs font-semibold text-forest-700">
                    Cari Nama
                    <span class="flex h-10.5 items-center gap-3 rounded-xl border border-field-border bg-white px-3 focus-within:border-forest-700 focus-within:ring-2 focus-within:ring-forest-700/15">
                        <svg class="size-4 shrink-0 fill-none stroke-slate-500 stroke-2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/></svg>
                        <input class="min-w-0 flex-1 border-0 bg-transparent text-sm font-normal text-forest-700 outline-none placeholder:text-muted" id="searchInput" name="search" type="search" value="{{ request('search') }}" placeholder="Contoh: Golden Aroma" autocomplete="off">
                    </span>
                </label>
                <label class="grid gap-2 text-xs font-semibold text-forest-700" for="typeFilter">
                    Jenis
                    <select class="h-10.5 w-full rounded-xl border border-field-border bg-white px-3 text-sm font-normal text-forest-700" id="typeFilter" name="jenis">
                        <option value="all" @selected(request('jenis', 'all') === 'all')>Semua Jenis</option>
                        <option value="Golden Aroma" @selected(request('jenis') === 'Golden Aroma')>Golden Aroma</option>
                        <option value="Honey Globe" @selected(request('jenis') === 'Honey Globe')>Honey Globe</option>
                    </select>
                </label>
                <label class="grid gap-2 text-xs font-semibold text-forest-700" for="sortFilter">
                    Urutkan
                    <select class="h-10.5 w-full rounded-xl border border-field-border bg-white px-3 text-sm font-normal text-forest-700" id="sortFilter" name="sort">
                        <option value="newest" @selected(request('sort', 'newest') === 'newest')>Panen Terbaru</option>
                        <option value="price-low" @selected(request('sort') === 'price-low')>Harga Terendah</option>
                        <option value="price-high" @selected(request('sort') === 'price-high')>Harga Tertinggi</option>
                    </select>
                </label>
                <label class="grid gap-2 text-xs font-semibold text-forest-700" for="priceFilter">
                    Rentang Harga
                    <select class="h-10.5 w-full rounded-xl border border-field-border bg-white px-3 text-sm font-normal text-forest-700" id="priceFilter" name="harga">
                        <option value="all" @selected(request('harga', 'all') === 'all')>Semua Harga</option>
                        <option value="under-38" @selected(request('harga') === 'under-38')>Di bawah Rp38.000</option>
                        <option value="38-40" @selected(request('harga') === '38-40')>Rp38.000–Rp40.000</option>
                    </select>
                </label>
                <label class="flex min-h-10.5 items-center gap-2 pb-2.5 text-sm font-medium text-forest-700">
                    <input type="hidden" name="stok_tersedia" value="0">
                    <input class="peer sr-only" id="stockToggle" name="stok_tersedia" type="checkbox" value="1" @checked(request('stok_tersedia', '1') === '1')>
                    <svg class="size-5 shrink-0 fill-field-border text-white peer-checked:fill-success peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-forest-700" viewBox="0 0 20 20" aria-hidden="true">
                        <circle cx="10" cy="10" r="9" />
                        <path d="m5.4 10.1 3 3 6.2-6.2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                    </svg>
                    <span class="whitespace-nowrap">Stok Tersedia</span>
                </label>
                <div class="flex items-center gap-3 pb-2.5">
                    <button class="rounded-lg bg-forest-700 px-3 py-2 text-sm font-medium text-white transition hover:bg-forest-900" type="submit">Terapkan</button>
                    <a class="text-sm font-medium text-muted transition hover:text-forest-700" href="{{ route('katalog.index') }}">Reset</a>
                </div>
            </form>
        </section>

        <section class="px-6 pb-8" id="catalog" aria-labelledby="catalog-title">
            <div class="mx-auto max-w-site">
                <div class="mb-6">
                    <h2 class="font-display text-xl font-bold text-forest-700" id="catalog-title">Hasil Panen Tersedia</h2>
                    <p class="mt-1 text-caption text-muted">{{ $melons->count() ? "Menampilkan {$melons->count()} jenis Melon siap kirim" : 'Tidak ada hasil yang sesuai dengan filter.' }}</p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2" id="productGrid">
                    @foreach ($melons as $melon)
                    <article class="flex min-w-0 flex-col overflow-hidden rounded-2xl border border-card-border bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="relative h-70 w-full overflow-hidden bg-brand-surface">
                            <img class="h-full w-full object-cover object-center" src="{{ asset(str_starts_with($melon->gambar, 'images/') ? $melon->gambar : 'images/'.$melon->gambar) }}" alt="{{ $melon->nama }} matang di tanaman greenhouse" loading="lazy" decoding="async">
                            <span class="absolute left-3 top-3 rounded-full bg-product-badge px-3 py-1 text-xs font-medium text-forest-700">{{ $melon->status }}</span>
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="font-display text-lg font-bold text-product-title">{{ $melon->nama }}</h3>
                            <p class="mt-2 text-caption leading-5 text-product-muted">{{ $melon->deskripsi }} • Stok: {{ $melon->stok_kg }} kg</p>
                            <div class="mt-auto pt-5">
                                <p class="mb-3 font-bold text-gold-700"><span class="text-xl">Rp{{ number_format($melon->harga_per_kg, 0, ',', '.') }}</span> <span class="text-xs font-normal text-product-muted">/ kg</span></p>
                                <a class="flex w-full items-center justify-center gap-2 rounded-lg bg-forest-700 py-2.5 text-sm font-medium text-white transition hover:bg-forest-900" href="{{ route('melon.show', $melon) }}">
                                    <svg class="size-4 fill-none stroke-current stroke-2" viewBox="0 0 20 20" aria-hidden="true"><path d="M2 10s3-4.5 8-4.5S18 10 18 10s-3 4.5-8 4.5S2 10 2 10Z"/><circle cx="10" cy="10" r="2.2"/></svg>
                                    Lihat Produk
                                </a>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
        </section>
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
