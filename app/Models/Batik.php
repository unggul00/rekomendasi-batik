<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batik extends Model
{
    use HasFactory;

    protected $table = 'batiks';

    protected $fillable = [
        'nama_batik', 
        'deskripsi', 
        'harga', 
        'motif', 
        'bahan', 
        'warna', 
        'kategori', 
        'gambar'
    ];

    protected $casts = [
        'harga' => 'integer',
    ];

    public function komentars()
    {
        return $this->hasMany(Komentar::class);
    }

    public function getSkorAttribute()
    {
        $rataRata = $this->komentars()->where('is_positif', true)->avg('rating');
        return $rataRata ? round($rataRata * 2, 1) : null;
    }

    public function getJumlahKomentarAttribute()
    {
        return $this->komentars()->count();
    }

    /**
     * Accessor: persentase komentar positif dari total komentar.
     * Akses lewat $batik->persentase_positif
     */
    public function getPersentasePositifAttribute()
    {
        $total = $this->komentars()->count();
        if ($total === 0) return 0;

        $positif = $this->komentars()->where('is_positif', true)->count();
        return round(($positif / $total) * 100, 1);
    }

    /**
     * Accessor: status Best Seller.
     * Syarat: minimal 5 komentar masuk, dan minimal 80% di antaranya positif.
     * Akses lewat $batik->is_best_seller
     */
    public function getIsBestSellerAttribute()
    {
        $totalKomentar = $this->jumlah_komentar;
        if ($totalKomentar < 5) return false;

        return $this->persentase_positif >= 80;
    }
}