<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | Melon Golden</title>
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

            <section class="auth-card" aria-labelledby="register-title">
                <h2 id="register-title">Buat Akun Baru</h2>
                <p class="auth-description">Daftar untuk memesan hasil panen melon segar langsung dari greenhouse.</p>

                @if (session('status'))
                    <div class="auth-alert auth-alert-success" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="auth-alert auth-alert-error" role="alert">
                        Periksa kembali data pendaftaran Anda.
                    </div>
                @endif

                <form action="{{ route('register.process') }}" method="POST">
                    @csrf

                    <div class="auth-field">
                        <label for="name">Nama Lengkap</label>
                        <div class="auth-input-wrap">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="8" r="3.2" stroke="currentColor" stroke-width="1.7"/>
                                <path d="M5.5 20v-1.6a6.5 6.5 0 0 1 13 0V20h-13Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                                required
                            >
                        </div>
                        @error('name')
                            <p class="auth-error" id="name-error">{{ $message }}</p>
                        @enderror
                    </div>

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
                        <label for="password">Kata Sandi</label>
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
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                required
                            >
                        </div>
                        @error('password')
                            <p class="auth-error" id="password-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <div class="auth-input-wrap">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 3.5 19 6v5.2c0 4.2-2.8 7.7-7 9.3-4.2-1.6-7-5.1-7-9.3V6l7-2.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi kata sandi"
                                autocomplete="new-password"
                                @if ($errors->has('password') || $errors->has('password_confirmation')) aria-invalid="true" aria-describedby="password-confirmation-error" @endif
                                required
                            >
                        </div>
                        @if ($errors->has('password_confirmation'))
                            <p class="auth-error" id="password-confirmation-error">{{ $errors->first('password_confirmation') }}</p>
                        @elseif ($errors->has('password') && str_contains($errors->first('password'), 'confirmation'))
                            <p class="auth-error" id="password-confirmation-error">{{ $errors->first('password') }}</p>
                        @endif
                    </div>

                    <button class="auth-submit" type="submit">Daftar Akun</button>
                </form>

                <p class="auth-register">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Masuk di sini</a>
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
