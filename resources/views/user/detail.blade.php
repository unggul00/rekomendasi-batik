<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $batik->nama_batik }} - Dinari Batik</title>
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

        .navbar-dinari { background: var(--coklat-tua); padding: 14px 0; }
        .navbar-dinari .brand-mark {
            display: flex; align-items: center; gap: 10px;
            font-weight: 800; font-size: 1.25rem; color: #fff; text-decoration: none;
        }
        .navbar-dinari .icon-circle {
            width: 36px; height: 36px; border-radius: 10px;
            background: rgba(255,255,255,0.12);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .navbar-dinari .icon-circle svg { width: 22px; height: 22px; }
        .navbar-dinari .nav-link { color: rgba(255,255,255,0.75) !important; font-weight: 500; font-size: 0.92rem; }
        .navbar-dinari .nav-link.active { color: #fff !important; font-weight: 600; }
        .btn-admin {
            background: linear-gradient(135deg, var(--coklat-muda), var(--emas));
            color: var(--coklat-tua) !important; font-weight: 700; border-radius: 8px;
            padding: 8px 18px; font-size: 0.88rem; border: none; text-decoration: none;
            transition: transform 0.15s ease;
        }
        .btn-admin:hover { transform: translateY(-1px); }

        .breadcrumb-wrap { padding: 26px 0 6px; }
        .breadcrumb-wrap a { color: var(--coklat); text-decoration: none; font-weight: 600; }
        .breadcrumb-wrap span { color: #b9a98f; }

        .detail-img-wrap {
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(59,36,20,0.12);
        }
        .detail-img-wrap img { width: 100%; height: 460px; object-fit: cover; display: block; }
        .detail-img-placeholder {
            width: 100%; height: 460px;
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px;
            background: linear-gradient(160deg, #efe3ce, #e4d3b3);
            color: #a68c5f; position: relative; overflow: hidden;
        }
        .detail-img-placeholder .kawung-bg { position: absolute; inset: 0; opacity: 0.5;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64'%3E%3Cg fill='none' stroke='%237b3f00' stroke-opacity='0.2' stroke-width='1.3'%3E%3Cellipse cx='32' cy='15' rx='9' ry='13'/%3E%3Cellipse cx='49' cy='32' rx='13' ry='9'/%3E%3Cellipse cx='32' cy='49' rx='9' ry='13'/%3E%3Cellipse cx='15' cy='32' rx='13' ry='9'/%3E%3Ccircle cx='32' cy='32' r='3.5'/%3E%3C/g%3E%3C/svg%3E"); }
        .detail-img-placeholder i { font-size: 3rem; position: relative; z-index: 1; }
        .detail-img-placeholder span { font-weight: 600; position: relative; z-index: 1; }

        .detail-nama { font-weight: 800; font-size: 2rem; color: var(--coklat-tua); margin-bottom: 6px; }
        .detail-harga { font-size: 1.8rem; font-weight: 800; color: var(--coklat); }
        .detail-divider { border-top: 1px solid #e6ddcc; margin: 18px 0; }

        .badge-best-seller {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #e63946, #ff8fa3);
            box-shadow: 0 4px 10px rgba(0,0,0,0.18);
            margin-bottom: 10px;
        }

        .spec-table { background: #fff; border-radius: 14px; overflow: hidden; box-shadow: 0 8px 22px rgba(59,36,20,0.06); }
        .spec-row { display: flex; align-items: center; padding: 14px 20px; border-bottom: 1px solid #f2e9d8; }
        .spec-row:last-child { border-bottom: none; }
        .spec-label { width: 110px; color: #9a8f80; font-size: 0.9rem; font-weight: 500; }
        .spec-badge {
            padding: 6px 14px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; color: #fff;
            background: var(--coklat);
        }
        .spec-badge.kategori[data-kategori="Batik Tulis"]    { background: linear-gradient(135deg, #7b3f00, #c9832e); }
        .spec-badge.kategori[data-kategori="Batik Cap"]       { background: linear-gradient(135deg, #3f6b4f, #6fa87f); }
        .spec-badge.kategori[data-kategori="Batik Printing"]  { background: linear-gradient(135deg, #3f5b7b, #7fa3c9); }
        .spec-badge.kategori[data-kategori="Batik Kombinasi"] { background: linear-gradient(135deg, #7b3f5b, #c9829f); }
        .spec-badge.motif  { background: linear-gradient(135deg, #2b8fa3, #6cc3d6); }
        .spec-badge.warna  { background: linear-gradient(135deg, #6b6b6b, #a3a3a3); }
        .spec-badge.bahan  { background: linear-gradient(135deg, #b8860b, #d4a24e); }

        .btn-kembali {
            border: 1.5px solid #e6ddcc; color: var(--teks); background: #fff;
            border-radius: 9px; padding: 10px 20px; font-weight: 600; font-size: 0.9rem;
            text-decoration: none; display: inline-flex; align-items: center; gap: 6px;
        }
        .btn-kembali:hover { border-color: var(--coklat-muda); color: var(--coklat); }

        .section-title { font-weight: 800; font-size: 1.4rem; color: var(--coklat-tua); margin-bottom: 20px; }
        .rekomendasi-card {
            border: none; border-radius: 14px; overflow: hidden; background: #fff;
            box-shadow: 0 8px 20px rgba(59,36,20,0.07); text-decoration: none; color: inherit;
            display: block; transition: transform 0.15s ease;
        }
        .rekomendasi-card:hover { transform: translateY(-4px); color: inherit; }
        .rekomendasi-card img { width: 100%; height: 160px; object-fit: cover; display: block; }
        .rekomendasi-card .rk-placeholder {
            width: 100%; height: 160px; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(160deg, #efe3ce, #e4d3b3); color: #a68c5f;
        }
        .rekomendasi-card .rk-body { padding: 14px; }
        .rekomendasi-card .rk-nama { font-weight: 700; font-size: 0.95rem; color: var(--coklat-tua); margin-bottom: 4px; }
        .rekomendasi-card .rk-harga { font-weight: 700; color: var(--coklat); font-size: 0.9rem; }
        .rekomendasi-card .rk-skor {
            font-size: 0.75rem; color: #9a8f80; margin-top: 8px;
        }
        .badge-kemiripan {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            color: #fff;
        }
        .badge-kemiripan.level-sangat-rendah { background: #c0524d; }
        .badge-kemiripan.level-rendah        { background: #d68a3c; }
        .badge-kemiripan.level-sedang        { background: #cba43c; }
        .badge-kemiripan.level-tinggi        { background: #4a90a4; }
        .badge-kemiripan.level-sangat-tinggi { background: #4f9e5c; }

        .rating-summary {
            background: #fff; border-radius: 16px; padding: 26px; text-align: center;
            box-shadow: 0 8px 22px rgba(59,36,20,0.06);
        }
        .rating-summary .angka { font-size: 2.6rem; font-weight: 800; color: var(--coklat-tua); line-height: 1; }
        .rating-summary .jumlah { color: #9a8f80; font-size: 0.85rem; margin-top: 10px; }

        .komentar-item {
            background: #fff; border-radius: 14px; padding: 18px 20px; margin-bottom: 14px;
            box-shadow: 0 6px 16px rgba(59,36,20,0.05);
        }
        .komentar-item .nama-komentar { font-weight: 700; color: var(--coklat-tua); }
        .komentar-item .isi-komentar { font-size: 0.9rem; color: var(--teks); margin-top: 4px; }
        .komentar-item .tanggal-komentar { font-size: 0.75rem; color: #b9a98f; }

        .form-komentar {
            background: #fff; border-radius: 16px; padding: 26px;
            box-shadow: 0 8px 22px rgba(59,36,20,0.06);
        }
        .form-komentar label { font-weight: 600; font-size: 0.87rem; color: var(--teks); }
        .form-komentar .form-control {
            border-radius: 9px; border: 1.5px solid #e6ddcc; background: #fdfbf7; font-size: 0.92rem;
        }
        .form-komentar .form-control:focus {
            border-color: var(--coklat-muda); box-shadow: 0 0 0 4px rgba(212,162,78,0.15);
        }

        .btn-kirim-komentar {
            background: linear-gradient(135deg, var(--coklat), var(--coklat-muda));
            color: #fff; border: none; border-radius: 9px; padding: 11px 24px;
            font-weight: 700; font-size: 0.92rem;
        }
        .btn-kirim-komentar:hover { color: #fff; }

        .empty-komentar { text-align: center; padding: 30px; color: #b9a98f; }

        .footer-batik {
            position: relative; background: var(--coklat-tua); color: rgba(255,255,255,0.7);
            padding: 42px 0; text-align: center; overflow: hidden; margin-top: 60px;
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
            Dinari Batik
        </a>
        <div class="navbar-nav ms-auto flex-row gap-3 align-items-center">
            <a class="nav-link" href="{{ route('beranda') }}"><i class="bi bi-house-door-fill me-1"></i>Beranda</a>
            <a class="nav-link" href="/katalog">Katalog</a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a class="btn-admin" href="{{ route('admin.batik.tambah') }}">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Data
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="nav-link" style="background:none; border:none;">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            @else
                <a class="btn-admin" href="{{ route('login') }}">
                    <i class="bi bi-box-arrow-in-right me-1"></i>Login
                </a>
            @endauth
        </div>
    </div>
</nav>

<div class="container breadcrumb-wrap">
    <a href="/katalog">Katalog</a>
    <span> / {{ $batik->nama_batik }}</span>
</div>

<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="detail-img-wrap">
                @if($batik->gambar)
                    <img src="{{ asset('storage/produk/' . $batik->gambar) }}" alt="{{ $batik->nama_batik }}">
                @else
                    <div class="detail-img-placeholder">
                        <div class="kawung-bg"></div>
                        <i class="bi bi-image"></i>
                        <span>Belum ada gambar</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-6">
            @if($batik->is_best_seller)
                <span class="badge-best-seller"> Best Seller</span>
            @endif
            <h1 class="detail-nama">{{ $batik->nama_batik }}</h1>
            <div class="detail-divider"></div>
            <div class="detail-harga mb-3">Rp {{ number_format($batik->harga, 0, ',', '.') }}</div>

            <div class="spec-table mb-4">
                <div class="spec-row">
                    <span class="spec-label">Motif</span>
                    <span class="spec-badge motif">{{ $batik->motif }}</span>
                </div>
                <div class="spec-row">
                    <span class="spec-label">Warna</span>
                    <span class="spec-badge warna">{{ $batik->warna }}</span>
                </div>
                <div class="spec-row">
                    <span class="spec-label">Bahan</span>
                    <span class="spec-badge bahan">{{ $batik->bahan }}</span>
                </div>
                <div class="spec-row">
                    <span class="spec-label">Kategori</span>
                    <span class="spec-badge kategori" data-kategori="{{ $batik->kategori }}">{{ $batik->kategori }}</span>
                </div>
            </div>

            @if($batik->deskripsi)
                <p class="mb-4" style="color:#6b5c48;">{{ $batik->deskripsi }}</p>
            @endif

            <div class="d-flex gap-2 flex-wrap">
                <a href="https://wa.me/6281215678024?text={{ urlencode('Halo, saya tertarik memesan batik: ' . $batik->nama_batik . ' (Rp ' . number_format($batik->harga, 0, ',', '.') . ')') }}"
                   target="_blank"
                   class="btn-kembali" style="background: #25D366; color: #fff; border-color: #25D366;">
                    <i class="bi bi-whatsapp"></i> Pesan via WhatsApp
                </a>
                <a href="/katalog" class="btn-kembali">
                    <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                </a>
            </div>
        </div>
    </div>

    @if($rekomendasi->count())
    <div class="mt-5">
        <h3 class="section-title">Rekomendasi Serupa</h3>
        <div class="row g-3">
            @foreach($rekomendasi as $r)
            <div class="col-md-4">
                <a href="{{ route('batik.detail', $r->id) }}" class="rekomendasi-card">
                    @if($r->gambar)
                        <img src="{{ asset('storage/produk/' . $r->gambar) }}" alt="{{ $r->nama_batik }}">
                    @else
                        <div class="rk-placeholder"><i class="bi bi-image"></i></div>
                    @endif
                    <div class="rk-body">
                        <div class="rk-nama">{{ $r->nama_batik }}</div>
                        <div class="rk-harga">Rp {{ number_format($r->harga, 0, ',', '.') }}</div>
                        <div class="rk-skor">
                            <span class="badge-kemiripan level-{{ \Illuminate\Support\Str::slug($r->interpretasi) }}">
                                {{ $r->interpretasi }} &middot; {{ round($r->skor_kemiripan * 100) }}%
                            </span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="mt-5">
        <h3 class="section-title">Ulasan Pembeli</h3>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="rating-summary">
                    <div class="angka">{{ $batik->skor ?? '-' }}</div>
                    <div class="jumlah">{{ $batik->jumlah_komentar }} ulasan</div>
                </div>

                <div class="mt-4">
                    @forelse($batik->komentars as $k)
                        <div class="komentar-item">
                            <div class="nama-komentar">{{ $k->nama }}</div>
                            <div class="isi-komentar">{{ $k->komentar }}</div>
                            <div class="tanggal-komentar mt-1">{{ $k->created_at->translatedFormat('d M Y, H:i') }}</div>
                        </div>
                    @empty
                        <div class="empty-komentar">
                            <i class="bi bi-chat-square-text" style="font-size:1.8rem; display:block; margin-bottom:8px;"></i>
                            Belum ada ulasan. Jadilah yang pertama!
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-8">
                <div class="form-komentar">
                    <h5 class="fw-bold mb-3" style="color: var(--coklat-tua);">Tulis Ulasanmu</h5>

                    @auth
                        <form action="{{ route('komentar.store', $batik->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" value="{{ auth()->user()->name }}" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="komentar" class="form-label">Komentar</label>
                                <textarea name="komentar" id="komentar" class="form-control" rows="4" placeholder="Bagaimana pendapatmu tentang batik ini?" required>{{ old('komentar') }}</textarea>
                                <div class="form-text" style="font-size:0.78rem; color:#b9a98f;">Rating bintang dihitung otomatis dari isi komentarmu.</div>
                                @error('komentar')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn-kirim-komentar">
                                <i class="bi bi-send-fill me-1"></i>Kirim Ulasan
                            </button>
                        </form>
                    @else
                        <p class="mb-3" style="color:#9a8f80;">Silakan login dulu untuk memberi ulasan.</p>
                        <a href="{{ route('login') }}" class="btn-kirim-komentar" style="text-decoration:none; display:inline-block;">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer-batik">
    <div class="kawung-bg"></div>
    <div class="container content">
        <p class="mb-0">&copy; 2026 Dinari Batik. Semua hak dilindungi.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>