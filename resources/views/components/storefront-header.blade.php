<div class="w-full bg-storefront-topbar px-6 py-2 text-xs text-white">
    <div class="mx-auto flex max-w-site flex-col gap-1 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
        <p>BUMDes Berseri, Desa Kebocoran — Penjualan Resmi Hasil Panen Greenhouse (Eceran &amp; Reseller)</p>
        <p class="shrink-0">Layanan Pengiriman: Senin–Minggu 08.00–16.00 WIB</p>
    </div>
</div>

<header class="border-b border-navbar-border bg-brand-surface">
    <nav class="mx-auto flex max-w-site flex-wrap items-center justify-between gap-x-6 gap-y-3 px-6 py-3" aria-label="Navigasi utama">
        <a class="flex items-center gap-3 rounded-xl text-forest-700 no-underline transition hover:text-forest-900" href="{{ route('katalog.index') }}" aria-label="Melon Golden, halaman utama">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-gray-200/80 bg-white p-0 shadow-xs">
                <img class="h-full w-full scale-logo object-contain" src="{{ asset('images/logo-melon-golden.jpeg') }}" alt="Logo Melon Golden">
            </span>
            <span class="font-baloo text-navbar-brand font-extrabold leading-none tracking-tight text-brand-title">Melon Golden</span>
        </a>

        <div class="order-3 flex w-full items-center justify-center gap-6 sm:order-0 sm:w-auto">
            <a @class([
                'border-b-2 px-1 py-2 text-sm font-bold transition',
                'border-forest-700 text-forest-700 hover:text-forest-900' => ! request()->routeIs('cart.index'),
                'border-transparent text-copy hover:text-forest-700' => request()->routeIs('cart.index'),
            ]) href="{{ route('katalog.index') }}#catalog">Katalog Melon</a>
            <a @class([
                'inline-flex items-center gap-2 border-b-2 px-1 py-2 text-sm font-bold transition',
                'border-forest-700 text-forest-700 hover:text-forest-900' => request()->routeIs('cart.index'),
                'border-transparent text-copy hover:text-forest-700' => ! request()->routeIs('cart.index'),
            ]) href="{{ route('cart.index') }}" aria-label="Keranjang, {{ array_sum(session('cart', [])) }} produk">
                Keranjang
                <span class="grid size-5 place-items-center rounded-full bg-[#7F4F24] text-micro font-semibold text-white">{{ array_sum(session('cart', [])) }}</span>
            </a>
        </div>

        <div class="flex items-center gap-3 text-sm">
            @auth
                <span>Halo, <strong class="font-display font-semibold text-forest-800">{{ auth()->user()->name }}</strong></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-lg border border-exit-border bg-white px-3 py-2 font-semibold text-copy transition hover:border-forest-700 hover:bg-forest-700 hover:text-white" type="submit">Keluar</button>
                </form>
            @else
                <a class="rounded-lg border border-exit-border bg-white px-3 py-2 font-semibold text-copy transition hover:border-forest-700 hover:bg-forest-700 hover:text-white" href="{{ route('login') }}">Masuk</a>
            @endauth
        </div>
    </nav>
</header>
