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
<body class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-page @else @yield('bodyClass', 'min-vh-100 bg-page font-sans text-copy') @endif">
    <div class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-shell @else @yield('shellClass', 'min-vh-100 d-md-flex') @endif">
        <aside class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-sidebar @else admin-sidebar d-flex min-vh-100 w-100 flex-shrink-0 flex-column justify-content-between bg-forest-sidebar px-4 py-4 text-white @endif">
            <div>
                <div class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-brand @else d-flex align-items-center gap-3 @endif">
                    <span class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-logo @else brand-logo d-flex flex-shrink-0 align-items-center justify-content-center overflow-hidden rounded-4 border border-neutral-soft bg-white p-0 shadow-sm @endif">
                        <img class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-logo-image @else h-100 w-100 logo-image-scale object-fit-contain @endif" src="{{ asset('images/logo-melon-golden.jpeg') }}" alt="Logo Melon Golden">
                    </span>
                    <div class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-brand-copy @endif">
                        <p class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-brand-name @else mb-0 font-baloo fs-5 fw-bold lh-1 text-brand-gold @endif">Melon Golden</p>
                        <p class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-brand-subtitle @else mb-0 mt-1 font-sans x-small fw-semibold text-uppercase letter-spacing-wide text-brand-green @endif">DASH PENGELOLA</p>
                    </div>
                </div>

                <div class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-divider @else admin-divider my-4 border-top @endif" aria-hidden="true"></div>

                <nav class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav @else d-flex flex-column gap-1 @endif" aria-label="Navigasi admin">
                    <a class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-link @else admin-layout-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 small fw-medium text-white-75 text-decoration-none transition-color @endif" href="{{ route('admin.produk.index') }}">
                        <svg class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-icon @else admin-layout-nav-icon flex-shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="7" height="7" x="3" y="3" rx="1.5"/>
                            <rect width="7" height="7" x="14" y="3" rx="1.5"/>
                            <rect width="7" height="7" x="14" y="14" rx="1.5"/>
                            <rect width="7" height="7" x="3" y="14" rx="1.5"/>
                        </svg>
                        Ringkasan
                    </a>
                    <a class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-link admin-produk-nav-link-active @else admin-layout-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 small fw-medium text-white-75 text-decoration-none transition-color @endif" href="{{ route('admin.produk.index') }}" @if(request()->routeIs('admin.produk.*', 'admin.products.*')) aria-current="page" @endif>
                        <svg class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-icon @else admin-layout-nav-icon flex-shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                    <a class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-link @else admin-layout-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 small fw-medium text-white-75 text-decoration-none transition-color @endif" href="#" aria-disabled="true">
                        <svg class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-icon @else admin-layout-nav-icon flex-shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 10V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l2-1.14"/>
                            <path d="m7.5 4.27 9 5.15"/>
                            <polyline points="3.29 7 12 12 20.71 7"/>
                            <line x1="12" x2="12" y1="22" y2="12"/>
                            <circle cx="18.5" cy="17.5" r="3.5"/>
                            <path d="m17 17.5 1 1 2-2"/>
                        </svg>
                        Stok &amp; Barang Masuk
                    </a>
                    <a class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-link @else admin-layout-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 small fw-medium text-white-75 text-decoration-none transition-color @endif" href="#" aria-disabled="true">
                        <svg class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-icon @else admin-layout-nav-icon flex-shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                            <path d="M3 6h18"/>
                            <path d="M16 10a4 4 0 0 1-8 0"/>
                        </svg>
                        Kelola Pesanan
                    </a>
                    <a class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-link @else admin-layout-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 small fw-medium text-white-75 text-decoration-none transition-color {{ request()->routeIs('admin.komentar*') ? 'active fw-semibold text-white' : '' }} @endif" href="{{ route('admin.komentar') }}" @if(request()->routeIs('admin.komentar*')) aria-current="page" @endif>
                        <svg class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-icon @else admin-layout-nav-icon flex-shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                            <path d="M13 8H7"/>
                            <path d="M17 12H7"/>
                        </svg>
                        Kelola Komentar
                    </a>
                    <a class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-link @else admin-layout-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 small fw-medium text-white-75 text-decoration-none transition-color @endif" href="#" aria-disabled="true">
                        <svg class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-icon @else admin-layout-nav-icon flex-shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 20h18"/>
                            <rect width="3.5" height="6" x="5" y="11" rx="0.75"/>
                            <rect width="3.5" height="9" x="10.25" y="8" rx="0.75"/>
                            <rect width="3.5" height="12" x="15.5" y="5" rx="0.75"/>
                        </svg>
                        Laporan
                    </a>
                </nav>
            </div>

            <div class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-sidebar-bottom @endif">
                <div class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-divider @else admin-divider my-4 border-top @endif" aria-hidden="true"></div>
                <nav class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav @else d-flex flex-column gap-1 @endif" aria-label="Tautan toko dan akun">
                    <a class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-link @else admin-layout-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 small fw-medium text-white-75 text-decoration-none transition-color @endif" href="{{ route('katalog.index') }}">
                        <svg class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-icon @else admin-layout-nav-icon flex-shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 9l1.5-5h15L21 9"/>
                            <path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>
                            <path d="M5 11.5V19a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7.5"/>
                            <path d="M10 21v-4a2 2 0 0 1 4 0v4"/>
                        </svg>
                        Lihat Toko
                    </a>
                    <a class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-link @else admin-layout-nav-link d-flex align-items-center gap-3 rounded-3 px-3 py-2 small fw-medium text-white-75 text-decoration-none transition-color @endif" href="{{ route('katalog.index') }}">
                        <svg class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-nav-icon @else admin-layout-nav-icon flex-shrink-0 @endif" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11 4h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6"/>
                            <path d="M15 12H4"/>
                            <path d="m8 8-4 4 4 4"/>
                        </svg>
                        Keluar
                    </a>
                </nav>
            </div>
        </aside>

        <main class="@if (request()->routeIs('admin.produk.*', 'admin.products.*')) admin-produk-main @else @yield('mainClass', 'admin-layout-main flex-grow-1 px-4 py-4 px-sm-5 py-sm-5 font-sans') @endif">
            @yield('content')
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
