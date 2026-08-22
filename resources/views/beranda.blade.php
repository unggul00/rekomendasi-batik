<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dinari Batik - Katalog Batik Indonesia</title>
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
            --teks: #4a3c2c;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: var(--krem); color: var(--teks); margin: 0; }
        .kawung-bg {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Cg fill='none' stroke='white' stroke-opacity='0.35' stroke-width='1.3'%3E%3Cellipse cx='32' cy='15' rx='9' ry='13'/%3E%3Cellipse cx='49' cy='32' rx='13' ry='9'/%3E%3Cellipse cx='32' cy='49' rx='9' ry='13'/%3E%3Cellipse cx='15' cy='32' rx='13' ry='9'/%3E%3Ccircle cx='32' cy='32' r='3.5'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 64px 64px; background-repeat: repeat;
        }
        .navbar-dinary { background: var(--coklat-tua); padding: 14px 0; }
        .navbar-dinary .brand-mark { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 1.25rem; color: #fff; text-decoration: none; }
        .navbar-dinary .icon-circle { width: 36px; height: 36px; border-radius: 10px; background: rgba(255,255,255,0.12); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .navbar-dinary .icon-circle svg { width: 22px; height: 22px; }
        .navbar-dinary .nav-link { color: rgba(255,255,255,0.75) !important; font-weight: 500; font-size: 0.92rem; }
        .navbar-dinary .nav-link.active { color: #fff !important; font-weight: 600; }
        .btn-nav-outline {
            border: 1.5px solid rgba(255,255,255,0.35); color: #fff !important; border-radius: 8px;
            padding: 7px 16px; font-size: 0.88rem; font-weight: 600; text-decoration: none; transition: background 0.15s ease;
        }
        .btn-nav-outline:hover { background: rgba(255,255,255,0.1); color: #fff !important; }
        .btn-nav-solid {
            background: linear-gradient(135deg, var(--coklat-muda), var(--emas)); color: var(--coklat-tua) !important;
            font-weight: 700; border-radius: 8px; padding: 8px 18px; font-size: 0.88rem; text-decoration: none;
            transition: transform 0.15s ease;
        }
        .btn-nav-solid:hover { transform: translateY(-1px); color: var(--coklat-tua) !important; }
        .user-info { color: rgba(255,255,255,0.55) !important; font-size: 0.85rem; }

        .hero-section {
            position: relative;
            background: linear-gradient(160deg, var(--coklat-tua) 0%, var(--coklat) 55%, var(--coklat-muda) 100%);
            color: #fff; padding: 110px 0 100px; overflow: hidden; text-align: center;
        }
        .hero-section .kawung-bg { position: absolute; inset: 0; opacity: 0.16; pointer-events: none; }
        .hero-section .content { position: relative; z-index: 1; }
        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 8px; font-size: 0.75rem; font-weight: 600;
            letter-spacing: 2px; text-transform: uppercase; color: rgba(255,255,255,0.65); margin-bottom: 14px;
        }
        .hero-eyebrow .bar { width: 24px; height: 3px; border-radius: 2px; background: var(--emas); }
        .hero-section h1 { font-weight: 800; font-size: 3rem; text-shadow: 0 4px 18px rgba(0,0,0,0.25); }
        .hero-section .lead { color: rgba(255,255,255,0.8); font-size: 1.1rem; max-width: 560px; margin: 0 auto 34px; }
        .btn-mulai-belanja {
            background: linear-gradient(135deg, var(--emas), var(--coklat-muda)); color: var(--coklat-tua);
            font-weight: 800; border: none; border-radius: 12px; padding: 16px 38px; font-size: 1.05rem;
            text-decoration: none; display: inline-flex; align-items: center; gap: 10px;
            box-shadow: 0 14px 30px rgba(0,0,0,0.25); transition: transform 0.15s ease;
        }
        .btn-mulai-belanja:hover { transform: translateY(-3px); color: var(--coklat-tua); }

        .fitur-section { padding: 80px 0; }
        .fitur-card {
            background: #fff; border-radius: 16px; padding: 32px 24px; text-align: center; height: 100%;
            box-shadow: 0 8px 24px rgba(59,36,20,0.08);
        }
        .fitur-card .icon-wrap {
            width: 60px; height: 60px; border-radius: 16px; margin: 0 auto 18px;
            background: linear-gradient(135deg, var(--coklat-muda), var(--emas));
            display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.6rem;
        }
        .fitur-card h5 { font-weight: 700; color: var(--coklat-tua); margin-bottom: 10px; }
        .fitur-card p { color: #9a8f80; font-size: 0.9rem; margin: 0; }

        .footer-batik { position: relative; background: var(--coklat-tua); color: rgba(255,255,255,0.7); padding: 42px 0; text-align: center; overflow: hidden; }
        .footer-batik .kawung-bg { position: absolute; inset: 0; opacity: 0.08; pointer-events: none; }
        .footer-batik .content { position: relative; z-index: 1; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dinary sticky-top">
    <div class="container">
        <a class="brand-mark" href="{{ route('beranda') }}">
            <span class="icon-circle">
                <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="16" cy="9"  r="6" fill="#fff" fill-opacity="0.95"/>
                    <circle cx="23" cy="16" r="6" fill="#fff" fill-opacity="0.75"/>
                    <circle cx="16" cy="23" r="6" fill="#fff" fill-opacity="0.95"/>
                    <circle cx="9"  cy="16" r="6" fill="#fff" fill-opacity="0.75"/>
                    <circle cx="16" cy="16" r="3.4" fill="#3b2414"/>
                </svg>
            </span>
            Dinary Batik
        </a>
        <div class="navbar-nav ms-auto flex-row gap-3 align-items-center">
            <a class="nav-link active" href="{{ route('beranda') }}">Beranda</a>
            <a class="nav-link" href="{{ route('tentang') }}">Tentang Kami</a>
            @auth
                <span class="nav-link user-info mb-0">
                    <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                </span>
                <a class="btn-nav-solid" href="{{ route('batik.katalog') }}">Katalog</a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn-nav-outline" style="background:none; cursor:pointer;">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            @else
                <a class="btn-nav-outline" href="{{ route('login') }}">Masuk</a>
                <a class="btn-nav-solid" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<header class="hero-section">
    <div class="kawung-bg"></div>
    <div class="container content">
        <div class="hero-eyebrow justify-content-center">
            <span class="bar"></span>
            Koleksi Terkurasi
        </div>
        <h1>Katalog Batik Indonesia</h1>
        <p class="lead mx-auto">Temukan koleksi batik terbaik berdasarkan motif, bahan, dan warna pilihan. Belanja mudah, ulasan asli dari pembeli.</p>
        <a href="{{ route('batik.katalog') }}" class="btn-mulai-belanja">
            <i class="bi bi-shop"></i> Mulai Belanja
        </a>
    </div>
</header>

<section class="fitur-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="fitur-card">
                    <div class="icon-wrap"><i class="bi bi-collection-fill"></i></div>
                    <h5>Koleksi Lengkap</h5>
                    <p>Berbagai motif batik nusantara dengan bahan dan warna pilihan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fitur-card">
                    <div class="icon-wrap"><i class="bi bi-stars"></i></div>
                    <h5>Rekomendasi Cerdas</h5>
                    <p>Sistem merekomendasikan batik serupa berdasarkan motif dan warna.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fitur-card">
                    <div class="icon-wrap"><i class="bi bi-chat-heart-fill"></i></div>
                    <h5>Ulasan Asli</h5>
                    <p>Baca ulasan jujur dari pembeli sebelum memutuskan membeli.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer-batik">
    <div class="kawung-bg"></div>
    <div class="container content">
        <p class="mb-0">&copy; 2026 Skripsi Sistem Rekomendasi Batik &mdash; Dinary Batik</p>
        <small>Menggunakan Algoritma Content-Based Filtering</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>