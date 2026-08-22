<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Dinari Batik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --coklat-tua:#3b2414; --coklat:#7b3f00; --coklat-muda:#c9832e; --emas:#d4a24e; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--coklat-tua), var(--coklat));
            min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0;
            padding: 20px;
        }
        .login-card { background: #fff; border-radius: 20px; padding: 40px; max-width: 420px; width: 100%; box-shadow: 0 20px 50px rgba(0,0,0,0.25); }
        .login-card h3 { font-weight: 800; color: var(--coklat-tua); }
        .login-card p { color: #9a8f80; }
        .form-control { border-radius: 9px; border: 1.5px solid #e6ddcc; padding: 10px 14px; }
        .form-control:focus { border-color: var(--coklat-muda); box-shadow: 0 0 0 4px rgba(212,162,78,0.15); }
        .btn-login { background: linear-gradient(135deg, var(--coklat), var(--coklat-muda)); color: #fff; border: none; border-radius: 9px; padding: 12px; font-weight: 700; width: 100%; }
        .btn-login:hover { color: #fff; }
        a.link-daftar { color: var(--coklat); font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <div class="login-card">
        <h3 class="mb-1">Daftar Akun</h3>
        <p class="mb-4">Buat akun untuk mulai memberi ulasan batik</p>

        <form method="POST" action="{{ route('register.proses') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                @error('name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" required>
                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn-login mb-3">Daftar</button>
        </form>

        <p class="text-center mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="link-daftar">Masuk di sini</a></p>
    </div>
</body>
</html>