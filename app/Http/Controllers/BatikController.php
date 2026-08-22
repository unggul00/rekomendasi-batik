<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Batik;
use App\Models\Komentar;
use App\Models\User;
use App\Services\ContentBasedFilteringService;
use Illuminate\Support\Facades\Storage;

class BatikController extends Controller
{
    private const DEFAULT_IMAGES = ['default.png', 'parang.png', 'mega.png', 'kawung.png'];

    // Katalog User
    public function index()
    {
        $semuaBatik = Batik::all();
        return view('user.katalog', compact('semuaBatik'));
    }

    // Dashboard & Katalog Admin
    public function adminIndex()
    {
        $semuaBatik = Batik::all();

        // Variabel penunjang untuk Stat Cards di Admin Dashboard Blade
        $totalProduk   = $semuaBatik->count();
        $totalPengguna = User::count();
        $totalKomentar = Komentar::count();
        $totalScore    = $semuaBatik->sum('skor'); // Mengambil total jumlah skor batik

        return view('admin.dashboard', compact(
            'semuaBatik',
            'totalProduk',
            'totalPengguna',
            'totalKomentar',
            'totalScore'
        ));
    }

    // Form Tambah Batik
    public function create()
    {
        return view('admin.tambah');
    }

    // Simpan Batik Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_batik' => 'required|max:255',
            'deskripsi'  => 'required',
            'harga'      => 'required|numeric',
            'motif'      => 'required',
            'bahan'      => 'required',
            'warna'      => 'required',
            'kategori'   => 'required',
            'gambar'     => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $nama_gambar = 'default.png';

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $nama_gambar = 'batik_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('produk', $nama_gambar, 'public');
        }

        Batik::create([
            'nama_batik' => $request->nama_batik,
            'deskripsi'  => $request->deskripsi,
            'harga'      => $request->harga,
            'motif'      => $request->motif,
            'bahan'      => $request->bahan,
            'warna'      => $request->warna,
            'kategori'   => $request->kategori,
            'gambar'     => $nama_gambar,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data batik berhasil disimpan!');
    }

    // Detail Batik (User)
    public function show($id)
    {
        $batik = Batik::findOrFail($id);
        $rekomendasi = ContentBasedFilteringService::rekomendasikan($batik, 3);

        return view('user.detail', compact('batik', 'rekomendasi'));
    }

    // Simpan Komentar
    public function storeKomentar(Request $request, $id)
    {
        $request->validate([
            'komentar' => 'required|string|max:1000',
        ]);

        $batik = Batik::findOrFail($id);

        $batik->komentars()->create([
            'user_id'    => auth()->id(),
            'nama'       => auth()->user()->name,
            'komentar'   => $request->komentar,
            'rating'     => Komentar::hitungRating($request->komentar),
            'is_positif' => Komentar::analisisSentimen($request->komentar),
        ]);

        return redirect()->route('batik.detail', $id)->with('success', 'Komentar berhasil ditambahkan!');
    }

    // List Komentar (Admin)
    public function adminKomentar()
    {
        $semuaKomentar = Komentar::with('batik')->latest()->get();
        return view('admin.komentar', compact('semuaKomentar'));
    }

    // Hapus Komentar (Admin)
    public function destroyKomentar($id)
    {
        $komentar = Komentar::findOrFail($id);
        $komentar->delete();

        return redirect()->route('admin.komentar')->with('success', 'Komentar berhasil dihapus!');
    }

    // Fetch JSON Data untuk Modal Edit (AJAX)
    public function edit($id)
    {
        $batik = Batik::findOrFail($id);
        return response()->json($batik);
    }

    // Update Batik
    public function update(Request $request, $id)
    {
        $batik = Batik::findOrFail($id);

        $request->validate([
            'nama_batik' => 'required|max:255',
            'deskripsi'  => 'required',
            'harga'      => 'required|numeric',
            'motif'      => 'required',
            'bahan'      => 'required',
            'warna'      => 'required',
            'kategori'   => 'required',
            'gambar'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $nama_gambar = $batik->gambar;

        if ($request->hasFile('gambar')) {
            if ($batik->gambar && !in_array($batik->gambar, self::DEFAULT_IMAGES)) {
                Storage::disk('public')->delete('produk/' . $batik->gambar);
            }

            $file = $request->file('gambar');
            $nama_gambar = 'batik_' . time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('produk', $nama_gambar, 'public');
        }

        $batik->update([
            'nama_batik' => $request->nama_batik,
            'deskripsi'  => $request->deskripsi,
            'harga'      => $request->harga,
            'motif'      => $request->motif,
            'bahan'      => $request->bahan,
            'warna'      => $request->warna,
            'kategori'   => $request->kategori,
            'gambar'     => $nama_gambar,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data batik berhasil diperbarui!');
    }

    // Hapus Batik
    public function destroy($id)
    {
        $batik = Batik::findOrFail($id);

        if ($batik->gambar && !in_array($batik->gambar, self::DEFAULT_IMAGES)) {
            Storage::disk('public')->delete('produk/' . $batik->gambar);
        }

        $batik->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Data batik berhasil dihapus!');
    }
}