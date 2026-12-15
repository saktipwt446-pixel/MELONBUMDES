<div class="storefront-topbar px-4 py-2 small text-white">
    <div class="site-container d-flex flex-column gap-1 flex-sm-row align-items-sm-center justify-content-sm-between gap-sm-4">
        <p class="mb-0">BUMDes Berseri, Desa Kebocoran — Penjualan Resmi Hasil Panen Greenhouse (Eceran &amp; Reseller)</p>
        <p class="mb-0 flex-shrink-0">Layanan Pengiriman: Senin–Minggu 08.00–16.00 WIB</p>
    </div>
</div>

<header class="border-bottom border-navbar-border bg-brand-surface">
    <nav class="site-container d-flex flex-wrap flex-sm-nowrap align-items-center justify-content-between gap-3 px-4 py-3" aria-label="Navigasi utama">
        <a class="d-flex flex-shrink-0 align-items-center gap-3 rounded-3 text-forest-700 text-decoration-none transition-color hover-forest-dark" href="{{ route('katalog.index') }}" aria-label="Melon Golden, halaman utama">
            <span class="brand-logo d-flex flex-shrink-0 align-items-center justify-content-center overflow-hidden rounded-4 border border-neutral-soft bg-white">
                <img class="h-100 w-100 logo-image-scale object-fit-contain" src="{{ asset('images/logo-melon-golden.jpeg') }}" alt="Logo Melon Golden">
            </span>
            <span class="font-baloo navbar-brand-size fw-bolder lh-1 letter-spacing-tight text-brand-title text-nowrap">Melon Golden</span>
        </a>

        <div class="order-3 d-flex w-100 align-items-center justify-content-center gap-4 order-sm-0 w-sm-auto text-nowrap">
            <a @class([
                'border-bottom border-2 px-1 py-2 small fw-bold text-decoration-none transition-color',
                'store-nav-active' => ! request()->routeIs('cart.index'),
                'store-nav-inactive' => request()->routeIs('cart.index'),
            ]) href="{{ route('katalog.index') }}#catalog">Katalog Melon</a>
            <a @class([
                'd-inline-flex align-items-center gap-2 border-bottom border-2 px-1 py-2 small fw-bold text-decoration-none transition-color',
                'store-nav-active' => request()->routeIs('cart.index'),
                'store-nav-inactive' => ! request()->routeIs('cart.index'),
            ]) href="{{ route('cart.index') }}" aria-label="Keranjang, {{ array_sum(session('cart', [])) }} produk">
                Keranjang
                <span class="cart-count d-flex align-items-center justify-content-center rounded-circle bg-cart-badge small fw-semibold text-white">{{ array_sum(session('cart', [])) }}</span>
            </a>
        </div>

        <div class="d-flex flex-shrink-0 align-items-center gap-3 small text-nowrap ms-sm-auto">
            @auth
                <span>Halo, <strong class="font-display fw-semibold text-forest-800">{{ auth()->user()->name }}</strong></span>
                <form class="mb-0" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm exit-button border border-exit-border bg-white fw-semibold text-copy transition-color" type="submit">Keluar</button>
                </form>
            @else
                <a class="btn btn-sm exit-button border border-exit-border bg-white fw-semibold text-copy transition-color" href="{{ route('login') }}">Masuk</a>
            @endauth
        </div>
    </nav>
</header>