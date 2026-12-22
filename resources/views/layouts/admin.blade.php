<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1B4332">
    <title>@yield('title', 'Admin Produk') — Melon Golden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    @if (request()->routeIs('admin.produk.*', 'admin.products.*'))
        <link rel="stylesheet" href="{{ asset('css/admin-produk.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('css/admin-komentar.css') }}">
    @endif
    @yield('head')
</head>
@php($path = trim(request()->path(), '/'))
@php($isProductPage = request()->routeIs('admin.produk.*', 'admin.products.*') || str_starts_with($path, 'admin/produk') || str_starts_with($path, 'admin/products'))
@php($isDashboardPage = request()->routeIs('admin') || $path === 'admin')
@php($isRingkasanPage = request()->routeIs('admin.ringkasan') || $path === 'admin/ringkasan')
@php($isStockPage = request()->routeIs('admin.stok.*') || str_starts_with($path, 'admin/stok'))
@php($isOrderPage = request()->routeIs('orders.*') || str_starts_with($path, 'admin/orders'))
@php($isCommentPage = request()->routeIs('admin.comments.*') || str_starts_with($path, 'admin/comments'))
@php($isModerationPage = request()->routeIs('admin.komentar*') || str_starts_with($path, 'admin/komentar'))
@php($isReportPage = request()->routeIs('reports.*') || str_starts_with($path, 'admin/reports'))
<body class="@if ($isProductPage) admin-produk-page @else min-h-screen bg-page font-sans text-copy @endif">
    <div class="@if ($isProductPage) admin-produk-shell @else min-h-screen md:flex @endif">
        <aside class="@if ($isProductPage) admin-produk-sidebar @else relative z-50 flex min-h-screen w-full shrink-0 flex-col justify-between bg-[#244B24] px-4 py-6 text-white md:w-64 @endif">
            <div>
                <div class="@if ($isProductPage) admin-produk-brand @else flex items-center gap-3 @endif">
                    <span class="@if ($isProductPage) admin-produk-logo @else flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-full border border-gray-200/80 bg-white p-0 shadow-sm @endif">
                        <img class="@if ($isProductPage) admin-produk-logo-image @else h-full w-full object-contain @endif" src="{{ asset('images/logo-melon-golden.jpeg') }}" alt="Logo Melon Golden">
                    </span>
                    <div class="@if ($isProductPage) admin-produk-brand-copy @endif">
                        <p class="@if ($isProductPage) admin-produk-brand-name @else font-baloo text-xl font-bold leading-none text-[#FACC15] @endif">Melon Golden</p>
                        <p class="@if ($isProductPage) admin-produk-brand-subtitle @else mt-1.5 font-sans text-[11px] font-semibold uppercase tracking-[0.08em] text-[#C5D86D] @endif">DASH PENGELOLA</p>
                    </div>
                </div>

                <div class="@if ($isProductPage) admin-produk-divider @else my-4 border-t border-white/15 @endif" aria-hidden="true"></div>

                <nav aria-label="Navigasi admin">
                    <div class="@if ($isProductPage) admin-produk-nav @else space-y-1.5 @endif">
                        <a class="@if ($isProductPage) admin-produk-nav-link @else flex items-center gap-3 rounded-xl px-4 py-3 font-sans text-[13px] transition-colors @endif @if ($isDashboardPage) @if ($isProductPage) admin-produk-nav-link-active @else bg-[#496B48] font-semibold text-white @endif @else @if (! $isProductPage) font-medium text-white/85 hover:bg-white/10 hover:text-white @endif @endif" href="{{ route('admin') }}" @if ($isDashboardPage) aria-current="page" @endif>
                        <svg class="@if ($isProductPage) admin-produk-nav-icon @else h-[18px] w-[18px] shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="7" height="7" x="3" y="3" rx="1.5"/>
                            <rect width="7" height="7" x="14" y="3" rx="1.5"/>
                            <rect width="7" height="7" x="14" y="14" rx="1.5"/>
                            <rect width="7" height="7" x="3" y="14" rx="1.5"/>
                        </svg>
                        Dashboard
                    </a>
                    <a class="@if ($isProductPage) admin-produk-nav-link @else flex items-center gap-3 rounded-xl px-4 py-3 font-sans text-[13px] transition-colors @endif @if ($isRingkasanPage) @if ($isProductPage) admin-produk-nav-link-active @else bg-[#496B48] font-semibold text-white @endif @else @if (! $isProductPage) font-medium text-white/85 hover:bg-white/10 hover:text-white @endif @endif" href="{{ route('admin.ringkasan') }}" @if ($isRingkasanPage) aria-current="page" @endif>
                        <svg class="@if ($isProductPage) admin-produk-nav-icon @else h-[18px] w-[18px] shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 20h18"/>
                            <rect width="3.5" height="6" x="5" y="11" rx="0.75"/>
                            <rect width="3.5" height="9" x="10.25" y="8" rx="0.75"/>
                            <rect width="3.5" height="12" x="15.5" y="5" rx="0.75"/>
                        </svg>
                        Ringkasan Penjualan
                    </a>
                    <a class="@if ($isProductPage) admin-produk-nav-link @else flex items-center gap-3 rounded-xl px-4 py-3 font-sans text-[13px] transition-colors @endif @if ($isProductPage) admin-produk-nav-link-active @else @if (request()->routeIs('admin.produk.*', 'admin.products.*')) bg-[#496B48] font-semibold text-white @else font-medium text-white/85 hover:bg-white/10 hover:text-white @endif @endif" href="{{ route('admin.produk.index') }}" @if (request()->routeIs('admin.produk.*', 'admin.products.*')) aria-current="page" @endif>
                        <svg class="@if ($isProductPage) admin-produk-nav-icon @else h-[18px] w-[18px] shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m10 11 11 .9a1 1 0 0 1 .8 1.1l-.665 4.158a1 1 0 0 1-.988.842H20"/>
                            <path d="M16 18h-5"/>
                            <path d="M18 5a1 1 0 0 0-1 1v5.573"/>
                            <path d="M3 4h8.129a1 1 0 0 1 .99.863L13 11.246"/>
                            <path d="M4 11V4"/>
                            <path d="M7 15h.01"/>
                            <path d="M8 10.1V4"/>
                            <circle cx="18" cy="18" r="2"/>
                            <circle cx="7" cy="15" r="5"/>
                        </svg>
                        Produk &amp; Jadwal Panen
                    </a>
                    <a class="@if ($isProductPage) admin-produk-nav-link @else flex items-center gap-3 rounded-xl px-4 py-3 font-sans text-[13px] transition-colors @endif @if ($isStockPage) @if ($isProductPage) admin-produk-nav-link-active @else bg-[#496B48] font-semibold text-white @endif @else @if (! $isProductPage) font-medium text-white/85 hover:bg-white/10 hover:text-white @endif @endif" href="{{ route('admin.stok.index') }}" @if ($isStockPage) aria-current="page" @endif>
                        <svg class="@if ($isProductPage) admin-produk-nav-icon @else h-[18px] w-[18px] shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/>
                            <path d="m7.5 4.27 9 5.15"/>
                            <polyline points="3.29 7 12 12 20.71 7"/>
                            <line x1="12" x2="12" y1="22" y2="12"/>
                            <circle cx="18.5" cy="17.5" r="3.5"/>
                            <path d="m17 17.5 1 1 2-2"/>
                        </svg>
                        Stok &amp; Barang Masuk
                    </a>
                    <a class="@if ($isProductPage) admin-produk-nav-link @else flex items-center gap-3 rounded-xl px-4 py-3 font-sans text-[13px] transition-colors @endif @if ($isOrderPage) @if ($isProductPage) admin-produk-nav-link-active @else bg-[#496B48] font-semibold text-white @endif @else @if (! $isProductPage) font-medium text-white/85 hover:bg-white/10 hover:text-white @endif @endif" href="{{ route('orders.index') }}" @if ($isOrderPage) aria-current="page" @endif>
                        <svg class="@if ($isProductPage) admin-produk-nav-icon @else h-[18px] w-[18px] shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                            <path d="M3 6h18"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                        Kelola Pesanan
                    </a>
                    <a class="@if ($isProductPage) admin-produk-nav-link @else flex items-center gap-3 rounded-xl px-4 py-3 font-sans text-[13px] transition-colors @endif @if ($isCommentPage) @if ($isProductPage) admin-produk-nav-link-active @else bg-[#496B48] font-semibold text-white @endif @else @if (! $isProductPage) font-medium text-white/85 hover:bg-white/10 hover:text-white @endif @endif" href="{{ route('admin.comments.index') }}" @if ($isCommentPage) aria-current="page" @endif>
                        <svg class="@if ($isProductPage) admin-produk-nav-icon @else h-[18px] w-[18px] shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            <path d="M13 8H7"/>
                            <path d="M17 12H7"/>
                        </svg>
                        Komentar Pelanggan
                    </a>
                    <a class="@if ($isProductPage) admin-produk-nav-link @else flex items-center gap-3 rounded-xl px-4 py-3 font-sans text-[13px] transition-colors @endif @if ($isModerationPage) @if ($isProductPage) admin-produk-nav-link-active @else bg-[#496B48] font-semibold text-white @endif @else @if (! $isProductPage) font-medium text-white/85 hover:bg-white/10 hover:text-white @endif @endif" href="{{ route('admin.komentar') }}" @if ($isModerationPage) aria-current="page" @endif>
                        <svg class="@if ($isProductPage) admin-produk-nav-icon @else h-[18px] w-[18px] shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            <path d="M13 8H7"/>
                            <path d="M17 12H7"/>
                        </svg>
                        Manajemen Komentar
                    </a>
                    <a class="@if ($isProductPage) admin-produk-nav-link @else flex items-center gap-3 rounded-xl px-4 py-3 font-sans text-[13px] transition-colors @endif @if ($isReportPage) @if ($isProductPage) admin-produk-nav-link-active @else bg-[#496B48] font-semibold text-white @endif @else @if (! $isProductPage) font-medium text-white/85 hover:bg-white/10 hover:text-white @endif @endif" href="{{ route('reports.index') }}" @if ($isReportPage) aria-current="page" @endif>
                        <svg class="@if ($isProductPage) admin-produk-nav-icon @else h-[18px] w-[18px] shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 20h18"/>
                            <rect width="3.5" height="6" x="5" y="11" rx="0.75"/>
                            <rect width="3.5" height="9" x="10.25" y="8" rx="0.75"/>
                            <rect width="3.5" height="12" x="15.5" y="5" rx="0.75"/>
                        </svg>
                        Laporan
                    </a>
                    </div>
                </nav>
            </div>

            <div class="@if ($isProductPage) admin-produk-sidebar-bottom @endif">
                <div class="@if ($isProductPage) admin-produk-divider @else my-5 border-t border-white/15 @endif" aria-hidden="true"></div>
                <nav class="@if ($isProductPage) admin-produk-nav @else space-y-3 @endif" aria-label="Tautan toko dan akun">
                    <a class="@if ($isProductPage) admin-produk-nav-link @else flex items-center gap-3 rounded-xl px-4 py-3 font-sans text-[13px] font-medium text-white/85 transition-colors hover:bg-white/10 hover:text-white @endif" href="{{ route('katalog.index') }}">
                        <svg class="@if ($isProductPage) admin-produk-nav-icon @else h-[18px] w-[18px] shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 9l1.5-5h15L21 9"/>
                            <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>
                            <path d="M5 11.5V19a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7.5"/>
                            <path d="M10 21v-4a2 2 0 0 1 4 0v4"/>
                        </svg>
                        Lihat Toko
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="@if ($isProductPage) admin-produk-nav-link w-100 border-0 bg-transparent text-start @else flex w-full items-center gap-3 rounded-xl border-0 bg-transparent px-4 py-3 text-left font-sans text-[13px] font-medium text-white/85 transition-colors hover:bg-white/10 hover:text-white @endif" type="submit">
                            <svg class="@if ($isProductPage) admin-produk-nav-icon @else h-[18px] w-[18px] shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M11 4h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6"/>
                                <path d="M15 12H4"/>
                                <path d="m8 8-4 4 4 4"/>
                            </svg>
                            Keluar
                        </button>
                    </form>
                </nav>
            </div>
        </aside>

        <main class="@if ($isProductPage) admin-produk-main @else min-w-0 flex-1 font-sans @if ($isReportPage) bg-[#F7F6EE] p-8 @elseif ($isOrderPage) bg-[#F8FAF5] px-4 py-6 sm:px-6 lg:px-10 lg:py-9 @elseif ($isStockPage) bg-[#F4F5F3] px-4 py-6 sm:px-6 lg:px-10 lg:py-9 @else bg-[#FAF8F2] px-4 py-6 sm:px-6 lg:px-10 lg:py-9 @endif @endif">
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
