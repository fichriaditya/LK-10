<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laravel Starter Kit</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body {
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <!-- Laravel Logo -->
                <svg viewBox="0 0 62 65" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 48px; height: 48px; margin-bottom: 16px;">
                    <path d="M59.95 18.06L32.22 2.05a3.86 3.86 0 00-3.86 0L2.05 18.06a3.86 3.86 0 00-1.93 3.34v32a3.86 3.86 0 001.93 3.34l27.73 16.01a3.86 3.86 0 003.86 0l27.73-16.01a3.86 3.86 0 001.93-3.34v-32a3.86 3.86 0 00-1.93-3.34z" fill="#FF2D20"/>
                    <path d="M30 16.75l17.32 10v20L30 56.75l-17.32-10v-20L30 16.75z" fill="#FFF"/>
                </svg>
                <h2>Selamat Datang Kembali</h2>
                <p>Silakan masuk menggunakan akun Anda</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="contoh@email.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                </div>

                <button type="submit" class="btn-primary" style="margin-top: 10px;">Masuk</button>
            </form>
        </div>
    </div>

</body>
</html>
