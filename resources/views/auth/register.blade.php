<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Pasir Heulang</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">
    <div class="auth-card">
        <h2>Buat Akun Baru</h2>
        <p class="subtitle">Bergabunglah untuk memesan penginapan</p>

        @if ($errors->any())
            <div class="error-msg">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="input-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" required autofocus placeholder="Masukkan nama Anda">
            </div>
            <div class="input-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" required placeholder="contoh@email.com">
            </div>
            <div class="input-group">
                <label for="password">Kata Sandi (Minimal 8 karakter)</label>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" required placeholder="Buat kata sandi">
                    <button type="button" class="toggle-password">👁️</button>
                </div>
            </div>
            <div class="input-group">
                <label for="password_confirmation">Ulangi Kata Sandi</label>
                <div class="password-wrapper">
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ketik ulang kata sandi">
                    <button type="button" class="toggle-password">👁️</button>
                </div>
            </div>

            <button type="submit" class="btn-submit">Daftar Akun</button>
        </form>

        <div class="auth-links">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a><br><br>
            <a href="/">← Kembali ke Beranda</a>
        </div>
    </div>

    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
