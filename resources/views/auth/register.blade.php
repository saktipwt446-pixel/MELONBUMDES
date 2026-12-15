
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | MELONBUMDES</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f5f3e9;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 950px;
            min-height: 600px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(39, 76, 40, 0.12);
        }

        .register-info {
            background: #315b36;
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-info h1 {
            font-size: 36px;
            margin-bottom: 18px;
        }

        .register-info p {
            line-height: 1.8;
            color: #e5efdf;
        }

        .register-form {
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-form h2 {
            color: #315b36;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d9dfd4;
            border-radius: 9px;
            outline: none;
        }

        input:focus {
            border-color: #4d804d;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 7px;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #477a46;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
        }

        button:hover {
            background: #315b36;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .login-link a {
            color: #477a46;
            font-weight: bold;
            text-decoration: none;
        }

        @media (max-width: 700px) {
            .register-container {
                grid-template-columns: 1fr;
            }

            .register-info {
                padding: 35px;
            }

            .register-form {
                padding: 35px;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <div class="register-info">
        <h1>MELONBUMDES</h1>
        <p>
            Bergabunglah bersama MELONBUMDES
            dan nikmati kemudahan mendapatkan
            melon berkualitas dari pertanian lokal.
        </p>
    </div>

    <div class="register-form">
        <h2>Buat Akun</h2>
        <p class="subtitle">Daftarkan diri Anda sekarang.</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <p class="login-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login di sini</a>
        </p>
    </div>

</div>

</body>
</html>
