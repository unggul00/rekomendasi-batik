<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Dinari Batik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --coklat-tua: #3b2414; --coklat: #7b3f00; --coklat-muda: #c9832e;
            --krem: #f5ecdd; --emas: #d4a24e; --teks: #4a3c2c;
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
        .btn-nav-outline { border: 1.5px solid rgba(255,255,255,0.35); color: #fff !important; border-radius: 8px; padding: 7px 16px; font-size: 0.88rem; font-weight: 600; text-decoration: none; }
        .btn-nav-solid { background: linear-gradient(135deg, var(--coklat-muda), var(--emas)); color: var(--coklat-tua) !important; font-weight: 700; border-radius: 8px; padding: 8px 18px; font-size: 0.88rem; text-decoration: none; }
        .user-info { color: rgba(255,255,255,0.55) !important; font-size: 0.85rem; }

        .page-header {
            background: linear-gradient(160deg, var(--coklat-tua) 0%, var(--coklat) 55%, var(--coklat-muda) 100%);
            color: #fff; padding: 90px 0; text-align: center; position: relative; overflow: hidden;
        }
        .page-header .kawung-bg { position: absolute; inset: 0; opacity: 0.16; pointer-events: none; }
        .page-header .content { position: relative; z-index: 1; }
        .hero-eyebrow {
            display: inline-flex; align-items: center; gap: 8px; font-size: 0.75rem; font-weight: 600;
            letter-spacing: 2px; text-transform: uppercase; color: rgba(255,255,255,0.65); margin-bottom: 14px;
        }
        .hero-eyebrow .bar { width: 24px; height: 3px; border-radius: 2px; background: var(--emas); }
        .page-header h1 { font-weight: 800; font-size: 2.6rem; text-shadow: 0 4px 18px rgba(0,0,0,0.25); margin-bottom: 14px; }
        .page-header p.lead { color: rgba(255,255,255,0.8); font-size: 1.05rem; max-width: 560px; margin: 0 auto; }

        .section-tentang { padding: 90px 0 30px; }
        .section-title-wrap { text-align: center; margin-bottom: 50px; }
        .section-title-wrap .eyebrow {
            font-size: 0.75rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;
            color: var(--coklat-muda); margin-bottom: 8px; display: block;
        }
        .section-title-wrap h2 { font-weight: 800; font-size: 1.9rem; color: var(--coklat-tua); }

        .kisah-visual {
            height: 100%; min-height: 320px; border-radius: 20px; position: relative; overflow: hidden;
            background: linear-gradient(160deg, #efe3ce, #e4d3b3);
            display: flex; align-items: center; justify-content: center;
        }
        .kisah-visual .kawung-bg { position: absolute; inset: 0; opacity: 0.4;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Cg fill='none' stroke='%237b3f00' stroke-opacity='0.25' stroke-width='1.3'%3E%3Cellipse cx='32' cy='15' rx='9' ry='13'/%3E%3Cellipse cx='49' cy='32' rx='13' ry='9'/%3E%3Cellipse cx='32' cy='49' rx='9' ry='13'/%3E%3Cellipse cx='15' cy='32' rx='13' ry='9'/%3E%3Ccircle cx='32' cy='32' r='3.5'/%3E%3C/g%3E%3C/svg%3E"); }
        .kisah-visual .icon-besar {
            position: relative; z-index: 1; width: 100px; height: 100px; border-radius: 24px;
            background: linear-gradient(135deg, var(--coklat), var(--coklat-muda)); color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 2.6rem;
            box-shadow: 0 16px 34px rgba(59,36,20,0.25);
        }
        .kisah-teks h3 { font-weight: 800; color: var(--coklat-tua); font-size: 1.5rem; margin-bottom: 16px; }
        .kisah-teks p { color: #6b5c48; line-height: 1.8; font-size: 0.97rem; margin-bottom: 14px; }

        .nilai-card {
            background: #fff; border-radius: 16px; padding: 28px 22px; text-align: center; height: 100%;
            box-shadow: 0 6px 18px rgba(59,36,20,0.06); transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .nilai-card:hover { transform: translateY(-5px); box-shadow: 0 14px 28px rgba(59,36,20,0.14); }
        .nilai-card .icon-wrap {
            width: 56px; height: 56px; border-radius: 16px; margin: 0 auto 16px;
            background: linear-gradient(135deg, var(--coklat-muda), var(--emas));
            display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1.5rem;
        }
        .nilai-card h6 { font-weight: 700; color: var(--coklat-tua); margin-bottom: 8px; }
        .nilai-card p { color: #9a8f80; font-size: 0.85rem; margin: 0; }

        .cta-section {
            background: linear-gradient(135deg, var(--coklat-tua), var(--coklat));
            border-radius: 24px; padding: 56px 40px; text-align: center; color: #fff;
            position: relative; overflow: hidden; margin: 80px 0 0;
        }
        .cta-section .kawung-bg { position: absolute; inset: 0; opacity: 0.12; pointer-events: none; }
        .cta-section .content { position: relative; z-index: 1; }
        .cta-section h3 { font-weight: 800; font-size: 1.7rem; margin-bottom: 10px; }
        .cta-section p { color: rgba(255,255,255,0.75); margin-bottom: 26px; }

        .btn-mulai-belanja {
            background: linear-gradient(135deg, var(--emas), var(--coklat-muda)); color: var(--coklat-tua);
            font-weight: 800; border: none; border-radius: 12px; padding: 14px 32px; font-size: 1rem;
            text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
        }

        .footer-batik { position: relative; background: var(--coklat-tua); color: rgba(255,255,255,0.7); padding: 42px 0; text-align: center; overflow: hidden; margin-top: 80px; }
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
            <a class="nav-link" href="{{ route('beranda') }}">Beranda</a>
            <a class="nav-link active" href="{{ route('tentang') }}">Tentang Kami</a>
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

<header class="page-header">
    <div class="kawung-bg"></div>
    <div class="container content">
        <div class="hero-eyebrow justify-content-center">
            <span class="bar"></span>
            Kisah Kami
        </div>
        <h1>Merawat Warisan Batik Nusantara</h1>
        <p class="lead mx-auto">Dinary Batik hadir untuk menghubungkan pecinta batik dengan koleksi motif, bahan, dan warna terbaik dari seluruh Indonesia.</p>
    </div>
</header>

<div class="container">
    <!-- Kisah kami -->
    <section class="section-tentang">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="kisah-visual">
                    <div class="kawung-bg"></div>
                    <div class="icon-besar">
                        <i class="bi bi-flower2"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 kisah-teks">
                <h3>Siapa Kami</h3>
                <p>Dinary Batik adalah platform katalog batik yang menghadirkan koleksi dari berbagai motif dan daerah di Indonesia.</p>
                <p>Kami membantu Anda menemukan batik yang sesuai dengan selera, lengkap dengan pencarian dan rekomendasi berdasarkan motif dan warna serupa.</p>
                <p>Setiap ulasan yang tampil berasal dari pengguna asli yang telah login, sehingga informasi yang ditampilkan lebih dapat dipercaya.</p>
            </div>
        </div>
    </section>

    <!-- Nilai-nilai kami -->
    <section class="section-tentang">
        <div class="section-title-wrap">
            <span class="eyebrow">Komitmen Kami</span>
            <h2>Nilai yang Kami Pegang</h2>
        </div>
        <div class="row g-4">
            <div class="col-6 col-lg-3">
                <div class="nilai-card">
                    <div class="icon-wrap"><i class="bi bi-shield-check"></i></div>
                    <h6>Transparan</h6>
                    <p>Ulasan asli tanpa manipulasi, langsung dari pengguna terdaftar.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="nilai-card">
                    <div class="icon-wrap"><i class="bi bi-palette"></i></div>
                    <h6>Kaya Motif</h6>
                    <p>Koleksi beragam dari motif tradisional hingga kombinasi modern.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="nilai-card">
                    <div class="icon-wrap"><i class="bi bi-lightning-charge"></i></div>
                    <h6>Cepat & Mudah</h6>
                    <p>Pencarian dan rekomendasi instan sesuai kebutuhanmu.</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="nilai-card">
                    <div class="icon-wrap"><i class="bi bi-heart"></i></div>
                    <h6>Cinta Budaya</h6>
                    <p>Melestarikan warisan batik Indonesia lewat teknologi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Lokasi kami -->
    <section class="section-tentang">
        <div class="section-title-wrap">
            <span class="eyebrow">Kunjungi Kami</span>
            <h2>Lokasi Toko Kami</h2>
        </div>
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div style="background:#fff; border-radius:16px; padding:28px; height:100%; box-shadow: 0 8px 24px rgba(59,36,20,0.08);">
                    <div style="width:52px; height:52px; border-radius:14px; background:linear-gradient(135deg, var(--coklat-muda), var(--emas)); display:flex; align-items:center; justify-content:center; color:#fff; font-size:1.3rem; margin-bottom:18px;">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>
                    <h5 style="font-weight:700; color:var(--coklat-tua); margin-bottom:10px;">Alamat</h5>
                    <p style="color:#6b5c48; line-height:1.7; margin-bottom:20px;">
                        Sambirejo, RT 05/RW 03,<br>
                        Kec. Gondangrejo,<br>
                        Kabupaten Karanganyar,<br>
                        Jawa Tengah 57378
                    </p>
                    <a href="https://www.google.com/maps/search/?api=1&query=Sambirejo+RT05+RW03+Gondangrejo+Karanganyar+Jawa+Tengah+57378"
                       target="_blank" class="btn-mulai-belanja" style="padding: 10px 20px; font-size: 0.88rem;">
                        <i class="bi bi-map"></i> Buka di Google Maps
                    </a>
                </div>
            </div>
            <div class="col-lg-7">
                <div style="border-radius:16px; overflow:hidden; height:100%; min-height:280px; box-shadow: 0 8px 24px rgba(59,36,20,0.08);">
                    <iframe
                        src="https://www.google.com/maps?q=Sambirejo,+RT05/RW03,+Kec.+Gondangrejo,+Kabupaten+Karanganyar,+Jawa+Tengah+57378&output=embed"
                        width="100%" height="100%" style="border:0; min-height:280px; display:block;"
                        allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section">
        <div class="kawung-bg"></div>
        <div class="content">
            <h3>Siap Menemukan Batik Favoritmu?</h3>
            <p>Jelajahi katalog kami dan temukan motif yang paling cocok untukmu.</p>
            <a href="{{ route('batik.katalog') }}" class="btn-mulai-belanja">
                <i class="bi bi-shop"></i> Mulai Belanja
            </a>
        </div>
    </section>
</div>

<footer class="footer-batik">
    <div class="kawung-bg"></div>
    <div class="container content">
        <p class="mb-1" style="font-size: 0.85rem;">
            <i class="bi bi-geo-alt-fill me-1"></i>Sambirejo, RT 05/RW 03, Kec. Gondangrejo, Kabupaten Karanganyar, Jawa Tengah 57378
        </p>
        <p class="mb-0">&copy; 2026 Dinary Batik. Semua hak dilindungi.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>