<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - Dinari Batik</title>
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

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--krem);
            color: var(--teks);
        }

        .kawung-bg {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Cg fill='none' stroke='white' stroke-opacity='0.35' stroke-width='1.3'%3E%3Cellipse cx='32' cy='15' rx='9' ry='13'/%3E%3Cellipse cx='49' cy='32' rx='13' ry='9'/%3E%3Cellipse cx='32' cy='49' rx='9' ry='13'/%3E%3Cellipse cx='15' cy='32' rx='13' ry='9'/%3E%3Ccircle cx='32' cy='32' r='3.5'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 64px 64px;
            background-repeat: repeat;
        }

        .navbar-dinari {
            background: var(--coklat-tua);
            padding: 14px 0;
        }
        .navbar-dinari .brand-mark {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 1.25rem;
            color: #fff;
            text-decoration: none;
        }
        .navbar-dinari .icon-circle {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255,255,255,0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .navbar-dinari .icon-circle svg { width: 22px; height: 22px; }
        .navbar-dinari .nav-link {
            color: rgba(255,255,255,0.75) !important;
            font-weight: 500;
            font-size: 0.92rem;
        }
        .navbar-dinari .nav-link.active { color: #fff !important; font-weight: 600; }
        .navbar-dinari .nav-link:hover { color: #fff !important; }
        .btn-login-nav {
            background: linear-gradient(135deg, var(--coklat-muda), var(--emas));
            color: var(--coklat-tua) !important;
            font-weight: 700;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 0.88rem;
            border: none;
            text-decoration: none;
            transition: transform 0.15s ease;
        }
        .btn-login-nav:hover { transform: translateY(-1px); color: var(--coklat-tua) !important; }

        .hero-section {
            position: relative;
            background: linear-gradient(160deg, var(--coklat-tua) 0%, var(--coklat) 55%, var(--coklat-muda) 100%);
            color: #fff;
            padding: 90px 0 76px;
            overflow: hidden;
        }
        .hero-section .kawung-bg {
            position: absolute;
            inset: 0;
            opacity: 0.16;
            pointer-events: none;
        }
        .hero-section .content { position: relative; z-index: 1; }
        .hero-section h1 {
            font-weight: 800;
            font-size: 2.7rem;
            text-shadow: 0 4px 18px rgba(0,0,0,0.25);
        }
        .hero-section .lead {
            color: rgba(255,255,255,0.8);
            font-size: 1.05rem;
        }
        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.65);
            margin-bottom: 14px;
        }
        .hero-eyebrow .bar { width: 24px; height: 3px; border-radius: 2px; background: var(--emas); }

        /* ===== Search bar ===== */
        .search-wrap {
            position: relative;
            max-width: 480px;
            margin: -32px auto 36px;
            z-index: 2;
        }
        .search-wrap input {
            width: 100%;
            padding: 14px 20px 14px 48px;
            border-radius: 14px;
            border: none;
            font-size: 0.95rem;
            box-shadow: 0 12px 30px rgba(59,36,20,0.18);
            color: var(--teks);
        }
        .search-wrap input:focus {
            outline: none;
            box-shadow: 0 12px 30px rgba(59,36,20,0.18), 0 0 0 4px rgba(212,162,78,0.3);
        }
        .search-wrap i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #b9a98f;
            font-size: 1.1rem;
        }
        .search-empty {
            display: none;
            text-align: center;
            padding: 50px 20px;
            color: #b9a98f;
        }
        .search-empty i { font-size: 2.2rem; display: block; margin-bottom: 10px; }

        .card-batik {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 8px 24px rgba(59,36,20,0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-batik:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 34px rgba(59,36,20,0.16);
        }
        .card-img-wrap { position: relative; }
        .card-img-top {
            height: 240px;
            width: 100%;
            object-fit: cover;
            display: block;
        }
        .img-placeholder {
            height: 240px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(160deg, #efe3ce, #e4d3b3);
            color: #a68c5f;
            position: relative;
            overflow: hidden;
        }
        .img-placeholder .kawung-bg {
            position: absolute;
            inset: 0;
            opacity: 0.5;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Cg fill='none' stroke='%237b3f00' stroke-opacity='0.2' stroke-width='1.3'%3E%3Cellipse cx='32' cy='15' rx='9' ry='13'/%3E%3Cellipse cx='49' cy='32' rx='13' ry='9'/%3E%3Cellipse cx='32' cy='49' rx='9' ry='13'/%3E%3Cellipse cx='15' cy='32' rx='13' ry='9'/%3E%3Ccircle cx='32' cy='32' r='3.5'/%3E%3C/g%3E%3C/svg%3E");
        }
        .img-placeholder i { font-size: 2rem; position: relative; z-index: 1; }
        .img-placeholder span { font-size: 0.82rem; font-weight: 600; position: relative; z-index: 1; }

        .badge-kategori {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.18);
            background: var(--coklat);
        }
        .badge-kategori[data-kategori="Batik Tulis"]      { background: linear-gradient(135deg, #7b3f00, #c9832e); }
        .badge-kategori[data-kategori="Batik Cap"]         { background: linear-gradient(135deg, #3f6b4f, #6fa87f); }
        .badge-kategori[data-kategori="Batik Printing"]    { background: linear-gradient(135deg, #3f5b7b, #7fa3c9); }
        .badge-kategori[data-kategori="Batik Kombinasi"]   { background: linear-gradient(135deg, #7b3f5b, #c9829f); }

        .badge-best-seller {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #e63946, #ff8fa3);
            box-shadow: 0 4px 10px rgba(0,0,0,0.18);
            z-index: 2;
        }

        .card-body-batik { padding: 20px; }
        .card-title-batik {
            font-weight: 700;
            font-size: 1.12rem;
            color: var(--coklat-tua);
            margin-bottom: 6px;
        }
        .meta-batik {
            font-size: 0.83rem;
            color: #9a8f80;
            line-height: 1.6;
            margin-bottom: 12px;
        }
        .meta-batik strong { color: var(--teks); font-weight: 600; }
        .harga-batik {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--coklat);
            margin-bottom: 14px;
        }
        .harga-batik small { font-size: 0.7rem; font-weight: 600; color: #b9a98f; }

        .btn-detail {
            background: var(--coklat-tua);
            color: #fff;
            border: none;
            border-radius: 9px;
            padding: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            width: 100%;
            transition: background 0.15s ease;
        }
        .btn-detail:hover { background: var(--coklat); color: #fff; }

        .empty-state {
            background: #fff;
            border-radius: 16px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(59,36,20,0.08);
        }
        .empty-state i { font-size: 3rem; color: var(--coklat-muda); margin-bottom: 14px; }

        .footer-batik {
            position: relative;
            background: var(--coklat-tua);
            color: rgba(255,255,255,0.7);
            padding: 42px 0;
            text-align: center;
            overflow: hidden;
        }
        .footer-batik .kawung-bg { position: absolute; inset: 0; opacity: 0.08; pointer-events: none; }
        .footer-batik .content { position: relative; z-index: 1; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dinari sticky-top">
    <div class="container">
        <a class="brand-mark" href="/katalog">
            <span class="icon-circle">
                <svg viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="16" cy="9"  r="6" fill="#fff" fill-opacity="0.95"/>
                    <circle cx="23" cy="16" r="6" fill="#fff" fill-opacity="0.75"/>
                    <circle cx="16" cy="23" r="6" fill="#fff" fill-opacity="0.95"/>
                    <circle cx="9"  cy="16" r="6" fill="#fff" fill-opacity="0.75"/>
                    <circle cx="16" cy="16" r="3.4" fill="#3b2414"/>
                </svg>
            </span>
            dinari Batik
        </a>
        <div class="navbar-nav ms-auto flex-row gap-3 align-items-center">
            <a class="nav-link" href="{{ route('beranda') }}">
                <i class="bi bi-arrow-left"></i> Beranda
            </a>
            <a class="nav-link active" href="/katalog">Katalog</a>
        </div>
    </div>
</nav>

<header class="hero-section text-center">
    <div class="kawung-bg"></div>
    <div class="container content">
        <div class="hero-eyebrow justify-content-center">
            <span class="bar"></span>
            Koleksi Terkurasi
        </div>
        <h1>Katalog Batik Indonesia</h1>
        <p class="lead">Temukan koleksi batik terbaik berdasarkan motif dan bahan pilihan</p>
    </div>
</header>

<div class="container my-5">
    <div class="search-wrap">
        <i class="bi bi-search"></i>
        <input type="text" id="searchBatik" placeholder="Cari motif, warna, bahan, atau nama batik...">
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row" id="gridBatik">
        @forelse($semuaBatik as $b)
        <div class="col-md-4 mb-4 item-batik"
             data-search="{{ strtolower($b->nama_batik.' '.$b->motif.' '.$b->bahan.' '.$b->warna.' '.$b->kategori) }}">
            <div class="card-batik h-100 d-flex flex-column">
                <div class="card-img-wrap">
                    @if($b->is_best_seller)
                        <span class="badge-best-seller"> Best Seller</span>
                    @endif
                    <span class="badge-kategori" data-kategori="{{ $b->kategori }}">{{ $b->kategori }}</span>

                    @if($b->gambar)
                        <img src="{{ asset('storage/produk/' . $b->gambar) }}" class="card-img-top" alt="{{ $b->nama_batik }}">
                    @else
                        <div class="img-placeholder">
                            <div class="kawung-bg"></div>
                            <i class="bi bi-image"></i>
                            <span>Belum ada gambar</span>
                        </div>
                    @endif
                </div>

                <div class="card-body-batik d-flex flex-column flex-grow-1">
                    <h5 class="card-title-batik">{{ $b->nama_batik }}</h5>
                    <p class="meta-batik mb-0">
                        <strong>Motif:</strong> {{ $b->motif }}<br>
                        <strong>Bahan:</strong> {{ $b->bahan }} &nbsp;|&nbsp; <strong>Warna:</strong> {{ $b->warna }}
                    </p>
                    <div class="harga-batik"><small>Rp</small> {{ number_format($b->harga, 0, ',', '.') }}</div>

                    <div class="mt-auto">
                        <a href="{{ route('batik.detail', $b->id) }}" class="btn-detail d-block text-decoration-none">
                            Lihat Detail &amp; Rekomendasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 my-4">
            <div class="empty-state">
                <i class="bi bi-inboxes"></i>
                <h4 class="fw-bold" style="color: var(--coklat-tua);">Belum ada koleksi batik</h4>
                <p class="text-muted mb-0">Nantikan koleksi batik terbaru dari kami.</p>
            </div>
        </div>
        @endforelse
    </div>

    <div class="search-empty" id="searchEmpty">
        <i class="bi bi-search"></i>
        Tidak ada batik yang cocok dengan pencarianmu.
    </div>
</div>

<footer class="footer-batik">
    <div class="kawung-bg"></div>
    <div class="container content">
        <p class="mb-0">&copy; 2026 Skripsi Sistem Rekomendasi Batik &mdash; Dinari Batik</p>
        <small>Menggunakan Algoritma Content-Based Filtering</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Pencarian live: filter kartu berdasarkan nama, motif, bahan, warna, kategori
    const inputSearch = document.getElementById('searchBatik');
    const semuaItem = document.querySelectorAll('#gridBatik .item-batik');
    const pesanKosong = document.getElementById('searchEmpty');

    if (inputSearch) {
        inputSearch.addEventListener('input', function() {
            const kata = this.value.trim().toLowerCase();
            let adaYangCocok = false;

            semuaItem.forEach(function(item) {
                const cocok = item.getAttribute('data-search').includes(kata);
                item.style.display = cocok ? '' : 'none';
                if (cocok) adaYangCocok = true;
            });

            pesanKosong.style.display = (!adaYangCocok && semuaItem.length > 0) ? 'block' : 'none';
        });
    }
</script>
</body>
</html>