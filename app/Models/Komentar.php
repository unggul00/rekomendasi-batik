<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    protected $fillable = ['batik_id', 'user_id', 'nama', 'komentar', 'rating', 'is_positif'];

    protected $casts = [
        'is_positif' => 'boolean',
    ];

    public function batik()
    {
        return $this->belongsTo(Batik::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Frasa negatif (2 kata) yang harus dicek lebih dulu, supaya kata positif
     * di dalamnya (mis. "baik" pada "kurang baik") tidak ikut terhitung positif.
     */
    private static function frasaNegatif(): array
    {
        return [
            'kurang baik', 'kurang bagus', 'kurang puas', 'kurang oke',
            'tidak bagus', 'tidak suka', 'tidak puas', 'tidak recommended',
            'tidak nyaman', 'tidak rapi', 'tidak sesuai',
        ];
    }

    private static function kataPositif(): array
    {
        return [
            'bagus', 'suka', 'mantap', 'keren', 'cantik', 'rapi', 'nyaman',
            'puas', 'oke', 'ok', 'baik', 'halus', 'adem', 'recommended',
            'rekomendasi', 'cepat', 'ramah', 'murah', 'berkualitas', 'indah',
            'kece', 'top', 'memuaskan', 'sesuai', 'original', 'awet',
        ];
    }

    private static function kataNegatif(): array
    {
        return [
            'jelek', 'buruk', 'kecewa', 'lambat', 'kasar', 'kotor', 'sobek',
            'rusak', 'mahal', 'kurang', 'busuk', 'lecek', 'luntur', 'palsu',
            'tipis', 'gatal', 'bau', 'cacat', 'menyesal', 'parah', 'jangan',
        ];
    }

    /**
     * Hitung berapa kali kata/frasa positif & negatif muncul di teks.
     * Return [jumlahPositif, jumlahNegatif]
     */
    private static function hitungKataKunci(string $teks): array
    {
        $teks = strtolower($teks);
        $jumlahPositif = 0;
        $jumlahNegatif = 0;

        // 1. Cek frasa negatif dulu (2 kata), lalu hapus frasa itu dari teks
        //    supaya kata positif di dalamnya tidak ikut terhitung positif.
        foreach (self::frasaNegatif() as $frasa) {
            if (str_contains($teks, $frasa)) {
                $jumlahNegatif++;
                $teks = str_replace($frasa, ' ', $teks);
            }
        }

        // 2. Baru cek kata tunggal pada teks yang sudah "dibersihkan" dari frasa negatif.
        foreach (self::kataPositif() as $kata) {
            if (str_contains($teks, $kata)) $jumlahPositif++;
        }
        foreach (self::kataNegatif() as $kata) {
            if (str_contains($teks, $kata)) $jumlahNegatif++;
        }

        return [$jumlahPositif, $jumlahNegatif];
    }

    /**
     * true = komentar positif (masuk skor), false = negatif (tidak masuk skor).
     */
    public static function analisisSentimen(string $teks): bool
    {
        [$positif, $negatif] = self::hitungKataKunci($teks);
        return $positif >= $negatif;
    }

    /**
     * Hitung rating bintang (1-5) berdasarkan intensitas kata di komentar.
     * - Komentar positif: makin banyak kata positif, makin tinggi rating (3-5)
     * - Komentar negatif: makin banyak kata negatif, makin rendah rating (1-2)
     */
    public static function hitungRating(string $teks): int
    {
        [$positif, $negatif] = self::hitungKataKunci($teks);

        if ($positif >= $negatif) {
            if ($positif >= 3) return 5;
            if ($positif == 2) return 4;
            return 3; // 1 kata positif atau netral (0,0)
        }

        if ($negatif >= 3) return 1;
        return 2;
    }
}