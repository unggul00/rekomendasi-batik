<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Dinari Batik</title>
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
            margin: 0;
        }

        .layout { display: flex; min-height: 100vh; }

        /* ===== Sidebar ===== */
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--coklat-tua);
            color: #fff;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 26px 22px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand .icon-circle {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--coklat-muda), var(--emas));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-brand .txt strong {
            display: block;
            font-size: 1rem;
            font-weight: 800;
        }
        .sidebar-brand .txt small {
            font-size: 0.68rem;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,0.55);
            font-weight: 600;
        }

        .sidebar-nav { padding: 18px 12px; flex-grow: 1; }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            margin-bottom: 4px;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .sidebar-nav a i { font-size: 1.05rem; width: 20px; text-align: center; }
        .sidebar-nav a:hover { background: rgba(255,255,255,0.06); color: #fff; }
        .sidebar-nav a.active {
            background: linear-gradient(135deg, var(--coklat), var(--coklat-muda));
            color: #fff;
            font-weight: 600;
        }
        .sidebar-nav .divider { height: 1px; background: rgba(255,255,255,0.08); margin: 10px 6px; }

        /* ===== Main content ===== */
        .main-content { flex-grow: 1; padding: 34px 40px; }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 26px;
            flex-wrap: wrap;
            gap: 16px;
        }
        .page-header h2 {
            font-weight: 800;
            color: var(--coklat-tua);
            margin-bottom: 4px;
        }

        .btn-tambah-produk {
            background: linear-gradient(135deg, var(--coklat-tua), var(--coklat));
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 22px;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            box-shadow: 0 10px 20px rgba(59,36,20,0.18);
            transition: transform 0.15s ease;
        }
        .btn-tambah-produk:hover { transform: translateY(-2px); color: #fff; }

        /* ===== Stat cards ===== */
        .stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 8px 22px rgba(59,36,20,0.06);
            height: 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card-link { cursor: pointer; text-decoration: none; display: block; color: inherit; }
        .stat-card-link:hover .stat-card {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(59,36,20,0.12);
        }
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 16px;
        }
        .stat-icon.produk   { background: #dbeafe; color: #2563eb; }
        .stat-icon.pengguna { background: #ede9fe; color: #7c3aed; }
        .stat-icon.komentar { background: #ffedd5; color: #ea580c; }
        .stat-icon.score    { background: #fce7f3; color: #db2777; }
        .stat-number { font-size: 1.9rem; font-weight: 800; color: var(--coklat-tua); line-height: 1; }
        .stat-label { color: #9a8f80; font-size: 0.88rem; margin-top: 6px; }

        /* ===== Table ===== */
        .table-wrap {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 8px 22px rgba(59,36,20,0.06);
            overflow: hidden;
        }
        .table-dinary { width: 100%; border-collapse: collapse; margin: 0; }
        .table-dinary thead th {
            background: #faf3e4;
            color: var(--coklat-tua);
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            padding: 16px 20px;
            border: none;
            text-align: left;
        }
        .table-dinary tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            border-top: 1px solid #f2e9d8;
            font-size: 0.9rem;
        }
        .table-dinary tbody tr:hover { background: #fdfaf3; }

        .thumb-produk { width: 52px; height: 52px; border-radius: 10px; object-fit: cover; }
        .thumb-placeholder {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            background: #efe3ce;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #a68c5f;
        }
        .nama-produk { font-weight: 700; color: var(--coklat-tua); }
        .score-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--emas);
            color: #fff;
            font-weight: 700;
        }

        .btn-edit-mini, .btn-hapus-mini {
            border: none;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 0.78rem;
            font-weight: 700;
        }
        .btn-edit-mini { background: var(--emas); color: #fff; }
        .btn-edit-mini:hover { background: var(--coklat-muda); color: #fff; }
        .btn-hapus-mini { background: #d9534f; color: #fff; }
        .btn-hapus-mini:hover { background: #c9302c; color: #fff; }
    </style>
</head>
<body>

<div class="layout">
    <!-- ===== Sidebar ===== -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="icon-circle">
                <i class="bi bi-flower1 text-white fs-4"></i>
            </span>
            <div class="txt">
                <strong>DINARY BATIK</strong>
                <small>ADMIN PANEL</small>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="active">
                <i class="bi bi-bar-chart-fill"></i> Dashboard
            </a>
            <a href="{{ route('admin.batik.tambah') }}">
                <i class="bi bi-plus-circle-fill"></i> Tambah Produk
            </a>
            <a href="{{ route('admin.komentar') }}">
                <i class="bi bi-chat-left-text-fill"></i> Kelola Komentar
            </a>
            <div class="divider"></div>
            <a href="{{ route('batik.katalog') }}">
                <i class="bi bi-globe2"></i> Lihat Website
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" style="all: unset; width: 100%;">
                    <a style="pointer-events: none;">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </button>
            </form>
        </nav>
    </aside>

    <!-- ===== Main content ===== -->
    <main class="main-content">
        <div class="page-header">
            <div>
                <h2>Dashboard Admin</h2>
                <p>Selamat datang, {{ Auth::user()->name ?? 'Admin' }}</p>
            </div>
            <a href="{{ route('admin.batik.tambah') }}" class="btn-tambah-produk">
                <i class="bi bi-plus-lg me-1"></i> TAMBAH PRODUK
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- ===== Stat cards ===== -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon produk"><i class="bi bi-box-seam-fill"></i></div>
                    <div class="stat-number">{{ $totalProduk ?? 0 }}</div>
                    <div class="stat-label">Total Produk</div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon pengguna"><i class="bi bi-people-fill"></i></div>
                    <div class="stat-number">{{ $totalPengguna ?? 0 }}</div>
                    <div class="stat-label">Pengguna</div>
                </div>
            </div>
            
            <div class="col-6 col-lg-3">
                <a href="{{ route('admin.komentar') }}" class="stat-card-link">
                    <div class="stat-card">
                        <div class="stat-icon komentar"><i class="bi bi-chat-dots-fill"></i></div>
                        <div class="stat-number">{{ $totalKomentar ?? 0 }}</div>
                        <div class="stat-label">Komentar</div>
                    </div>
                </a>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="stat-icon score"><i class="bi bi-star-fill"></i></div>
                    <div class="stat-number">{{ $totalScore ?? 0 }}</div>
                    <div class="stat-label">Total Score</div>
                </div>
            </div>
        </div>

        <!-- ===== Tabel produk ===== -->
        <div class="table-wrap">
            <table class="table-dinary">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Motif</th>
                        <th>Harga</th>
                        <th>Score</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semuaBatik as $b)
                    <tr>
                        <td>
                            @if($b->gambar)
                                <img src="{{ asset('storage/produk/' . $b->gambar) }}" class="thumb-produk" alt="{{ $b->nama_batik }}">
                            @else
                                <div class="thumb-placeholder"><i class="bi bi-image"></i></div>
                            @endif
                        </td>
                        <td>
                            <div class="nama-produk">{{ $b->nama_batik }}</div>
                        </td>
                        <td>{{ $b->kategori }}</td>
                        <td>{{ $b->motif }}</td>
                        <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                        <td><span class="score-pill">{{ $b->skor ?? '-' }}</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <button class="btn-edit-mini btn-edit" data-id="{{ $b->id }}" data-bs-toggle="modal" data-bs-target="#modalEdit">
                                    <i class="bi bi-pencil-fill"></i> EDIT
                                </button>
                                <form action="{{ route('admin.batik.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus produk?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-hapus-mini"><i class="bi bi-trash-fill"></i> HAPUS</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>

<!-- ===== MODAL EDIT POP-UP ===== -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header" style="background: linear-gradient(135deg, var(--coklat-tua), var(--coklat)); color: #fff; border: none;">
                <h5 class="modal-title fw-bold" id="modalEditLabel"><i class="bi bi-pencil-fill me-2"></i>Edit Data Batik</h5>
                <button type="button" class="btn-close" style="filter: invert(1);" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formEdit" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div id="loadingSpinner" class="text-center py-4 d-none">
                        <div class="spinner-border" style="color: var(--coklat-muda);" role="status"></div>
                        <p class="mt-2 text-muted">Memuat data...</p>
                    </div>

                    <div id="formContent">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Batik <span class="text-danger">*</span></label>
                                <input type="text" name="nama_batik" id="edit_nama_batik" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="harga" id="edit_harga" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Motif <span class="text-danger">*</span></label>
                                <input type="text" name="motif" id="edit_motif" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Bahan <span class="text-danger">*</span></label>
                                <input type="text" name="bahan" id="edit_bahan" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Warna <span class="text-danger">*</span></label>
                                <input type="text" name="warna" id="edit_warna" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori" id="edit_kategori" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                     <option value="Unisex">Unisex</option>
                                    <option value="Pria">Pria</option>
                                    <option value="Wanita">Wanita</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Ganti Gambar <small class="text-muted">(kosongkan jika tidak diganti)</small></label>
                                <input type="file" name="gambar" id="edit_gambar" class="form-control" accept="image/jpeg,image/png,image/jpg">
                                <div id="previewGambar" class="mt-2"></div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Deskripsi</label>
                                <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat batik..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-simpan-batik" style="background: linear-gradient(135deg, var(--coklat), var(--coklat-muda)); color:#fff; border:none; font-weight:700; border-radius:9px; padding:10px 22px;">
                        <i class="bi bi-save-fill me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.btn-edit').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');

            document.getElementById('loadingSpinner').classList.remove('d-none');
            document.getElementById('formContent').classList.add('d-none');

            document.getElementById('formEdit').action = '/admin/batik/' + id;

            fetch('/admin/batik/' + id + '/edit')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_nama_batik').value = data.nama_batik;
                    document.getElementById('edit_harga').value      = data.harga;
                    document.getElementById('edit_motif').value      = data.motif;
                    document.getElementById('edit_bahan').value      = data.bahan;
                    document.getElementById('edit_warna').value      = data.warna;
                    document.getElementById('edit_deskripsi').value  = data.deskripsi ?? '';

                    const selectKategori = document.getElementById('edit_kategori');
                    for (let opt of selectKategori.options) {
                        opt.selected = (opt.value === data.kategori);
                    }

                    const preview = document.getElementById('previewGambar');
                    if (data.gambar) {
                        preview.innerHTML = `
                            <p class="text-muted mb-1"><small>Gambar saat ini:</small></p>
                            <img src="/storage/produk/${data.gambar}" class="img-thumbnail" style="max-height:100px;" alt="Gambar saat ini">
                        `;
                    } else {
                        preview.innerHTML = '<small class="text-muted">Belum ada gambar.</small>';
                    }

                    document.getElementById('loadingSpinner').classList.add('d-none');
                    document.getElementById('formContent').classList.remove('d-none');
                })
                .catch(err => {
                    alert('Gagal memuat data. Silakan coba lagi.');
                    console.error(err);
                });
        });
    });

    document.getElementById('edit_gambar').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewGambar').innerHTML = `
                    <p class="text-muted mb-1"><small>Preview gambar baru:</small></p>
                    <img src="${e.target.result}" class="img-thumbnail" style="max-height:100px;" alt="Preview">
                `;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
</body>
</html>