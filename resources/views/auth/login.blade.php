<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Pasir Heulang</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">
    <div class="auth-card">
        <h2>Selamat Datang</h2>
        <p class="subtitle">Silakan masuk untuk melanjutkan</p>

        @if(session('success'))
            <div class="success-msg">✔️ {{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="error-msg">❌ Email atau Password yang Anda masukkan salah!</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="input-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" required autofocus placeholder="contoh@email.com">
            </div>
            <div class="input-group">
                <label for="password">Kata Sandi</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" required placeholder="Masukkan kata sandi">
                    <button type="button" class="toggle-password">👁️</button>
                </div>
            </div>
            <button type="submit" class="btn-submit">Masuk Sekarang</button>
        </form>

        <div class="auth-links">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a><br><br>
            <a href="/">← Kembali ke Beranda</a>
        </div>
    </div>

    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
