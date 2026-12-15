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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="bg-page font-sans text-copy min-vh-100">
    @include('components.storefront-header')

    <main>
        <section class="container py-4" aria-labelledby="hero-title">
            <div class="catalog-hero rounded-4 overflow-hidden bg-forest-800">
                <img class="catalog-hero-image" src="{{ asset('images/hero-greenhouse.png') }}" alt="Tanaman melon tumbuh di dalam greenhouse Desa Kebocoran" fetchpriority="high">
                <div class="catalog-hero-overlay"></div>
                <div class="catalog-hero-content d-flex align-items-center px-4 py-4 px-md-5">
                    <div class="hero-copy">
                        <p class="mb-4 d-inline-flex align-items-center gap-2 rounded-pill bg-hero-badge px-3 py-2 small fw-semibold lh-1 text-hero-badge-text">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                            Panen Langsung Greenhouse Desa Kebocoran
                        </p>
                        <h1 class="font-display fs-2 fw-bold lh-sm text-white" id="hero-title">Melon Premium Segar Siap Kirim dari Kebun Hidroponik</h1>
                        <p class="mt-3 mb-0 hero-subtitle">Pesan hasil panen Golden Aroma dan Honey Globe dengan timbangan akurat per kilogram.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="container pb-4" aria-labelledby="schedule-title">
            <div class="harvest-panel rounded-3 border border-panel-border bg-panel p-3 p-md-4">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-md-3">
                        <h2 class="font-display small fw-semibold text-forest-700" id="schedule-title">Jadwal panen aktif</h2>
                        <p class="mb-0 d-flex align-items-center gap-2 small fw-medium text-harvest-success">
                            <span class="harvest-indicator rounded-circle bg-harvest-success" aria-hidden="true"></span>
                            Panen berjalan
                        </p>
                    </div>
                    @foreach ($scheduleMelons as $melon)
                        <article class="col-12 col-md-4">
                            <div class="d-flex h-100 align-items-center justify-content-between gap-3 rounded-3 border border-field-border bg-white px-3 py-3 harvest-item">
                                <div>
                                    <h3 class="font-display small fw-medium text-forest-700">{{ $melon->greenhouse }} — {{ $melon->jenis }}</h3>
                                    <p class="mb-0 small text-muted">{{ $melon->jadwal_panen?->locale('id')->translatedFormat('d M Y') ?? 'Jadwal belum ditentukan' }} • {{ is_numeric($melon->tingkat_manis) ? 'Brix '.number_format((float) $melon->tingkat_manis, 1, ',', '.').'%' : $melon->tingkat_manis }}</p>
                                </div>
                                <strong class="flex-shrink-0 small fw-bold text-muted">{{ $melon->stok_kg }} kg</strong>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="container pb-4" aria-label="Filter katalog melon">
            <form class="filter-panel rounded-4 border border-panel-border bg-panel p-3 p-md-4 shadow-filter" id="filterForm" method="GET" action="{{ route('katalog.index') }}">
                <div class="row g-3 align-items-end">
                    <label class="col-12 col-md-6 col-lg-3 d-grid gap-2 small fw-semibold text-forest-700">
                        Cari Nama
                        <span class="d-flex align-items-center gap-2 rounded-3 border border-field-border bg-white px-3 filter-search-control">
                            <svg class="flex-shrink-0 text-secondary" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/></svg>
                            <input class="form-control border-0 bg-transparent text-forest-700 filter-search-input" id="searchInput" name="search" type="search" value="{{ request('search') }}" placeholder="Contoh: Golden Aroma" autocomplete="off">
                        </span>
                    </label>
                    <label class="col-12 col-sm-6 col-lg-2 d-grid gap-2 small fw-semibold text-forest-700" for="typeFilter">
                        Jenis
                        <select class="form-select border-field-border text-forest-700 filter-select" id="typeFilter" name="jenis">
                            <option value="all" @selected(request('jenis', 'all') === 'all')>Semua Jenis</option>
                            <option value="Golden Aroma" @selected(request('jenis') === 'Golden Aroma')>Golden Aroma</option>
                            <option value="Honey Globe" @selected(request('jenis') === 'Honey Globe')>Honey Globe</option>
                        </select>
                    </label>
                    <label class="col-12 col-sm-6 col-lg-2 d-grid gap-2 small fw-semibold text-forest-700" for="sortFilter">
                        Urutkan
                        <select class="form-select border-field-border text-forest-700 filter-select" id="sortFilter" name="sort">
                            <option value="newest" @selected(request('sort', 'newest') === 'newest')>Panen Terbaru</option>
                            <option value="price-low" @selected(request('sort') === 'price-low')>Harga Terendah</option>
                            <option value="price-high" @selected(request('sort') === 'price-high')>Harga Tertinggi</option>
                        </select>
                    </label>
                    <label class="col-12 col-sm-6 col-lg-2 d-grid gap-2 small fw-semibold text-forest-700" for="priceFilter">
                        Rentang Harga
                        <select class="form-select border-field-border text-forest-700 filter-select" id="priceFilter" name="harga">
                            <option value="all" @selected(request('harga', 'all') === 'all')>Semua Harga</option>
                            <option value="under-38" @selected(request('harga') === 'under-38')>Di bawah Rp38.000</option>
                            <option value="38-40" @selected(request('harga') === '38-40')>Rp38.000–Rp40.000</option>
                        </select>
                    </label>
                    <div class="col-12 col-lg-3 d-flex flex-nowrap align-items-center justify-content-between justify-content-lg-start gap-3 filter-actions-col">
                        <label class="d-flex align-items-center gap-2 mb-0 small fw-medium text-forest-700 stock-toggle-label flex-shrink-0">
                            <input type="hidden" name="stok_tersedia" value="0">
                            <input class="stock-toggle-input" id="stockToggle" name="stok_tersedia" type="checkbox" value="1" @checked(request('stok_tersedia', '1') === '1')>
                            <svg class="flex-shrink-0 stock-toggle-icon" width="20" height="20" viewBox="0 0 20 20" aria-hidden="true">
                                <circle cx="10" cy="10" r="9" />
                                <path d="m5.4 10.1 3 3 6.2-6.2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                            </svg>
                            <span class="text-nowrap">Stok Tersedia</span>
                        </label>
                        <div class="d-flex align-items-center gap-3 flex-shrink-0">
                            <button class="btn btn-forest btn-sm" type="submit">Terapkan</button>
                            <a class="small fw-medium text-muted text-decoration-none hover-forest text-nowrap" href="{{ route('katalog.index') }}">Reset</a>
                        </div>
                    </div>
                </div>
            </form>
        </section>

        <section class="container pb-4" id="catalog" aria-labelledby="catalog-title">
            <div class="mb-4">
                <h2 class="font-display fs-5 fw-bold text-forest-700" id="catalog-title">Hasil Panen Tersedia</h2>
                <p class="mb-0 small text-muted">{{ $melons->count() ? "Menampilkan {$melons->count()} jenis Melon siap kirim" : 'Tidak ada hasil yang sesuai dengan filter.' }}</p>
            </div>

            <div class="row g-4" id="productGrid">
                @foreach ($melons as $melon)
                    <article class="col-12 col-md-6">
                        <div class="product-card h-100 overflow-hidden rounded-4 border border-card-border bg-white shadow-sm">
                            <div class="position-relative overflow-hidden bg-brand-surface">
                                <img class="product-image w-100 object-fit-cover" src="{{ $melon->image_url }}" alt="{{ $melon->nama }} matang di tanaman greenhouse" loading="lazy" decoding="async">
                                <span class="position-absolute top-0 start-0 m-3 rounded-pill bg-white px-3 py-1 small fw-medium text-catalog-badge-text">{{ $melon->status }}</span>
                            </div>
                            <div class="d-flex flex-grow-1 flex-column p-4">
                                <h3 class="font-display fs-5 fw-bold text-product-title">{{ $melon->nama }}</h3>
                                <p class="small text-product-muted">{{ $melon->short_description ?? $melon->deskripsi }} • Stok: {{ $melon->stok_kg }} kg</p>
                                <div class="mt-auto pt-3">
                                    <p class="mb-3 fw-bold text-gold-700"><span class="fs-4">Rp{{ number_format($melon->harga_per_kg, 0, ',', '.') }}</span> <span class="small fw-normal text-product-muted">/ kg</span></p>
                                    <a class="btn btn-forest d-flex product-link-width align-items-center justify-content-center gap-2" href="{{ route('produk.show', \Illuminate\Support\Str::slug($melon->jenis)) }}">
                                        <svg class="flex-shrink-0" width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M2 10s3-4.5 8-4.5S18 10 18 10s-3 4.5-8 4.5S2 10 2 10Z"/><circle cx="10" cy="10" r="2.2"/></svg>
                                        Lihat Produk
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </main>

    @include('components.storefront-footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>