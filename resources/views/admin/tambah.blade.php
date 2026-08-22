<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Tambah Koleksi Batik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 10px; margin-top: 50px; }
        .card-header { background-color: #212529; color: white; border-radius: 10px 10px 0 0 !important; }
        .btn-success { background-color: #198754; border: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header p-3">
                    <h5 class="mb-0">Tambah Koleksi Batik Baru</h5>
                </div>
                <div class="card-body p-4">
                    
                    <form action="{{ route('admin.batik.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Nama Batik <span class="text-danger">*</span></label>
                                <input type="text" name="nama_batik" class="form-control" placeholder="Contoh: Batik Parang Cokelat" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Harga (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="harga" class="form-control" placeholder="Contoh: 150000" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Deskripsi <span class="text-danger">*</span></label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tuliskan deskripsi lengkap produk..." required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label small fw-bold">Motif <span class="text-danger">*</span></label>
                                <input type="text" name="motif" class="form-control" placeholder="Contoh: Parang" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label small fw-bold">Bahan <span class="text-danger">*</span></label>
                                <input type="text" name="bahan" class="form-control" placeholder="Contoh: Katun" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label small fw-bold">Warna <span class="text-danger">*</span></label>
                                <input type="text" name="warna" class="form-control" placeholder="Contoh: Cokelat" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label small fw-bold">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Pria">Pria</option>
                                    <option value="Unisex">Unisex</option>
                                    <option value="Wanita">Wanita</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4 mt-2">
                            <label class="form-label small fw-bold text-primary">Input Gambar Produk <span class="text-danger">*</span></label>
                            <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png,image/jpg" required>
                            <div class="form-text">Pilih foto batik terbaik (JPG/PNG, Maksimal 2MB).</div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success p-2 fw-bold">Simpan Data Batik</button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>