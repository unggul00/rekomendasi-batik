<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Komentar - Dinari Batik</title>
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

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--krem);
            color: var(--teks);
            margin: 0;
        }

        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--coklat-tua);
            color: #fff;
            display: flex;
            flex-direction: column;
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
        }
        .sidebar-nav a:hover { background: rgba(255,255,255,0.06); color: #fff; }
        .sidebar-nav a.active {
            background: linear-gradient(135deg, var(--coklat), var(--coklat-muda));
            color: #fff;
            font-weight: 600;
        }

        .main-content { flex-grow: 1; padding: 34px 40px; }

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
            padding: 16px 20px;
            text-transform: uppercase;
        }
        .table-dinary tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            border-top: 1px solid #f2e9d8;
            font-size: 0.9rem;
        }

        .btn-hapus-mini {
            background: #d9534f;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 7px 14px;
            font-size: 0.78rem;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="layout">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="icon-circle">
                <i class="bi bi-flower1 text-white fs-4"></i>
            </span>
            <div class="txt">
                <strong>DINARY BATIK</strong><br>
                <small>ADMIN PANEL</small>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}">
                <i class="bi bi-bar-chart-fill"></i> Dashboard
            </a>
            <a href="{{ route('admin.batik.tambah') }}">
                <i class="bi bi-plus-circle-fill"></i> Tambah Produk
            </a>
            <a href="{{ route('admin.komentar') }}" class="active">
                <i class="bi bi-chat-left-text-fill"></i> Kelola Komentar
            </a>
            <div class="divider"></div>
            <a href="{{ route('batik.katalog') }}">
                <i class="bi bi-globe2"></i> Lihat Website
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold" style="color: var(--coklat-tua);">Kelola Komentar & Ulasan</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-wrap">
            <table class="table-dinary">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Batik</th>
                        <th>Komentar</th>
                        <th>Sentimen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semuaKomentar as $k)
                    <tr>
                        <td><strong>{{ $k->nama ?? $k->user->name ?? 'Anonim' }}</strong></td>
                        <td>{{ $k->batik->nama_batik ?? '-' }}</td>
                        <td>"{{ $k->komentar }}"</td>
                        <td>
                            @if($k->is_positif)
                                <span class="badge bg-success">Positif</span>
                            @else
                                <span class="badge bg-danger">Negatif</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('admin.komentar.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-hapus-mini"><i class="bi bi-trash-fill"></i> HAPUS</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada komentar dari pengguna.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>