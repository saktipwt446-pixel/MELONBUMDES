<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Melon Golden</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page">
    <div class="auth-banner">
        Panen segar langsung dari Greenhouse BUMDes Berseri, Desa Kebocoran — Pemesanan hasil panen online resmi.
    </div>

    <main class="auth-main">
        <div class="auth-content">
            <header class="brand">
                <div class="brand-logo">
                    <img src="{{ asset('images/logo-melon-golden.jpeg') }}" alt="Logo Melon Golden">
                </div>
                <h1>Melon Golden</h1>
                <p>BUMDes Berseri <span aria-hidden="true">•</span> Desa Kebocoran</p>
            </header>

            <section class="auth-card" aria-labelledby="login-title">
                <h2 id="login-title">Masuk ke Akun Anda</h2>
                <p class="auth-description">Kelola pesanan panen melon atau lanjutkan belanja hasil panen.</p>

                @if (session('status'))
                    <div class="auth-alert auth-alert-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="auth-alert auth-alert-error" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="auth-field">
                        <label for="email">Email</label>
                        <div class="auth-input-wrap">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="3.5" y="5.5" width="17" height="13" rx="2" stroke="currentColor" stroke-width="1.7"/>
                                <path d="m4.5 7 7.5 5.5L19.5 7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                autocomplete="email"
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                required
                            >
                        </div>
                        @error('email')
                            <p class="auth-error" id="email-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <div class="auth-label-row">
                            <label for="password">Kata Sandi</label>
                            <a class="auth-forgot-link" href="#">Lupa kata sandi?</a>
                        </div>
                        <div class="auth-input-wrap">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.7"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                <circle cx="12" cy="15" r="1" fill="currentColor"/>
                            </svg>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                required
                            >
                        </div>
                        @error('password')
                            <p class="auth-error" id="password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="auth-submit" type="submit">Masuk Sekarang</button>
                </form>

                <p class="auth-register">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}">Daftar di sini</a>
                </p>
            </section>

            <a class="auth-back-link" href="{{ route('katalog.index') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M19 12H5m0 0 6 6m-6-6 6-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Kembali ke Katalog Melon
            </a>
        </div>
    </main>
</body>
</html>
