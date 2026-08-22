<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistem Rekomendasi Batik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --coklat-tua: #3b2414;
            --coklat: #7b3f00;
            --coklat-muda: #c9832e;
            --krem: #f5ecdd;
            --emas: #d4a24e;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--krem);
            background-image:
                radial-gradient(circle at 15% 20%, rgba(212,162,78,0.18) 0, transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(123,63,0,0.12) 0, transparent 40%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Cg fill='none' stroke='%237b3f00' stroke-opacity='0.07' stroke-width='1.2'%3E%3Cellipse cx='32' cy='15' rx='9' ry='13'/%3E%3Cellipse cx='49' cy='32' rx='13' ry='9'/%3E%3Cellipse cx='32' cy='49' rx='9' ry='13'/%3E%3Cellipse cx='15' cy='32' rx='13' ry='9'/%3E%3Ccircle cx='32' cy='32' r='3.5'/%3E%3C/g%3E%3C/svg%3E");
            background-repeat: no-repeat, no-repeat, repeat;
            background-size: auto, auto, 64px 64px;
            margin: 0;
            padding: 20px;
        }

        .wrapper {
            display: flex;
            width: 100%;
            max-width: 960px;
            min-height: 560px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(59, 36, 20, 0.25);
            background: #fff;
        }

        /* ===== Panel kiri: motif batik ===== */
        .panel-batik {
            flex: 1;
            position: relative;
            background:
                radial-gradient(circle at 20% 20%, rgba(212,162,78,0.25) 0, transparent 45%),
                radial-gradient(circle at 80% 75%, rgba(212,162,78,0.2) 0, transparent 40%),
                linear-gradient(160deg, var(--coklat-tua) 0%, var(--coklat) 55%, var(--coklat-muda) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 40px;
            color: #fff;
            overflow: hidden;
        }

        .panel-batik::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.5;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Cg fill='none' stroke='white' stroke-opacity='0.4' stroke-width='1.3'%3E%3Cellipse cx='32' cy='15' rx='9' ry='13'/%3E%3Cellipse cx='49' cy='32' rx='13' ry='9'/%3E%3Cellipse cx='32' cy='49' rx='9' ry='13'/%3E%3Cellipse cx='15' cy='32' rx='13' ry='9'/%3E%3Ccircle cx='32' cy='32' r='3.5'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 64px 64px;
            background-repeat: repeat;
            pointer-events: none;
        }

        .motif-circle {
            position: absolute;
            border: 2px solid rgba(255,255,255,0.25);
            border-radius: 50%;
        }
        .motif-circle.c1 { width: 220px; height: 220px; top: -60px; right: -60px; }
        .motif-circle.c2 { width: 140px; height: 140px; bottom: 30px; left: -40px; }
        .motif-circle.c3 { width: 90px; height: 90px; bottom: 110px; right: 30px; border-color: rgba(255,255,255,0.35); }

        .brand-mark {
            position: relative;
            z-index: 1;
            font-weight: 800;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand-mark .icon-circle {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .brand-mark .icon-circle svg {
            width: 26px;
            height: 26px;
            display: block;
        }

        .panel-batik .tagline {
            position: relative;
            z-index: 1;
        }
        .tagline .eyebrow {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }
        .tagline .eyebrow .bar {
            width: 28px;
            height: 3px;
            border-radius: 2px;
            background: linear-gradient(90deg, var(--emas), rgba(255,255,255,0.3));
        }
        .tagline .eyebrow span {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.65);
        }
        .tagline h2 {
            font-weight: 700;
            font-size: 1.75rem;
            line-height: 1.4;
            margin-bottom: 16px;
            text-shadow: 0 4px 18px rgba(0,0,0,0.25);
            letter-spacing: 0.2px;
        }
        .tagline h2 .accent {
            background: linear-gradient(90deg, var(--emas), #fff2d9);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .tagline p {
            color: rgba(255,255,255,0.75);
            font-size: 0.95rem;
            line-height: 1.6;
            margin: 0;
            max-width: 30ch;
        }

        /* ===== Panel kanan: form ===== */
        .panel-form {
            flex: 1;
            padding: 56px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-brand {
            display: none;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }
        .form-brand .icon-circle-sm {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--coklat);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .form-brand .icon-circle-sm svg { width: 20px; height: 20px; }
        .form-brand span {
            font-weight: 800;
            color: var(--coklat-tua);
            font-size: 1.05rem;
        }

        .login-title {
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--coklat-tua);
            margin-bottom: 6px;
        }
        .login-sub {
            color: #9a8f80;
            font-size: 0.92rem;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 600;
            color: #4a3c2c;
            font-size: 0.87rem;
            margin-bottom: 6px;
        }

        .input-group-custom {
            position: relative;
        }
        .input-group-custom i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #b9a98f;
            font-size: 1rem;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid #e6ddcc;
            background: #fdfbf7;
            font-size: 0.95rem;
        }
        .form-control:focus {
            border-color: var(--coklat-muda);
            box-shadow: 0 0 0 4px rgba(212,162,78,0.15);
            background: #fff;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--coklat) 0%, var(--coklat-muda) 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
            box-shadow: 0 10px 20px rgba(123,63,0,0.25);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 24px rgba(123,63,0,0.3);
            color: #fff;
        }
        .btn-login:active { transform: translateY(0); }

        .back-link {
            text-align: center;
            margin-top: 22px;
        }
        .back-link a {
            color: #9a8f80;
            font-size: 0.85rem;
            text-decoration: none;
        }
        .back-link a:hover { color: var(--coklat); }
        .back-link i { margin-right: 4px; }

        .alert-custom {
            border-radius: 10px;
            font-size: 0.85rem;
            border: none;
            padding: 12px 14px;
        }
        .alert-danger.alert-custom { background: #fde8e4; color: #9a3b2c; }
        .alert-success.alert-custom { background: #e5f4e7; color: #2c6e3a; }

        @media (max-width: 767px) {
            .panel-batik { display: none; }
            .panel-form { padding: 40px 28px; }
            .wrapper { border-radius: 18px; min-height: auto; }
            .form-brand { display: flex; }
        }
    </style>
</head>
<body>

<div class="wrapper">

    <!-- Panel kiri: dekoratif -->
    <div class="panel-batik">
        <span class="motif-circle c1"></span>
        <span class="motif-circle c2"></span>
        <span class="motif-circle c3"></span>

        <div class="brand-mark">
            <span class="icon-circle">
                <!-- Logo: motif kawung stilasi -->
                <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="16" cy="9"  r="6" fill="#fff" fill-opacity="0.95"/>
                    <circle cx="23" cy="16" r="6" fill="#fff" fill-opacity="0.75"/>
                    <circle cx="16" cy="23" r="6" fill="#fff" fill-opacity="0.95"/>
                    <circle cx="9"  cy="16" r="6" fill="#fff" fill-opacity="0.75"/>
                    <circle cx="16" cy="16" r="3.4" fill="#3b2414"/>
                </svg>
            </span>
            Dinari Batik
        </div>

        <div class="tagline">
            <div class="eyebrow">
                <span class="bar"></span>
                <span>Panel Admin</span>
            </div>
            <h2>Kelola Katalog Batik Indonesia <span class="accent">dengan Mudah</span></h2>
            <p>Masuk sebagai admin untuk menambah, mengubah, dan mengatur koleksi batik.</p>
        </div>
    </div>

    <!-- Panel kanan: form login -->
    <div class="panel-form">

        <!-- Brand tampil di mobile (panel kiri disembunyikan) -->
        <div class="form-brand">
            <span class="icon-circle-sm">
                <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="16" cy="9"  r="6" fill="#fff" fill-opacity="0.95"/>
                    <circle cx="23" cy="16" r="6" fill="#fff" fill-opacity="0.75"/>
                    <circle cx="16" cy="23" r="6" fill="#fff" fill-opacity="0.95"/>
                    <circle cx="9"  cy="16" r="6" fill="#fff" fill-opacity="0.75"/>
                    <circle cx="16" cy="16" r="3.4" fill="#7b3f00"/>
                </svg>
            </span>
            <span>Dinary Batik</span>
        </div>

        <div class="login-title">Selamat Datang Kembali</div>
        <div class="login-sub">Masuk untuk mengelola data batik</div>

        {{-- Alert error --}}
        @if($errors->any())
            <div class="alert alert-danger alert-custom alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i>
                <small>{{ $errors->first() }}</small>
                <button type="button" class="btn-close btn-sm ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-custom alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i>
                <small>{{ session('error') }}</small>
                <button type="button" class="btn-close btn-sm ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success alert-custom alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <small>{{ session('success') }}</small>
                <button type="button" class="btn-close btn-sm ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.login.proses') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group-custom">
                    <i class="bi bi-envelope-fill"></i>
                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="admin@example.com"
                           required autofocus>
                </div>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group-custom">
                    <i class="bi bi-lock-fill"></i>
                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••"
                           required>
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <div class="back-link">
            <a href="/katalog"><i class="bi bi-arrow-left"></i>Kembali ke Katalog</a>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>