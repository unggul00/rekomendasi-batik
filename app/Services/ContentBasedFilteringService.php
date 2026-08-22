<?php

namespace App\Services;

use App\Models\Batik;
use Illuminate\Support\Collection;

class ContentBasedFilteringService
{
    /**
     * Bobot masing-masing atribut. Motif dan kategori dianggap paling
     * menentukan kemiripan antar batik, sedangkan bahan dan warna
     * diberi bobot lebih kecil karena sifatnya lebih variatif/kurang khas.
     */
    protected static array $bobot = [
        'motif'    => 1.0,
        'kategori' => 1.0,
        'bahan'    => 0.7,
        'warna'    => 0.5,
    ];

    protected static function buatVektor(Batik $batik): array
    {
        $vektor = [];

        foreach (self::$bobot as $atribut => $bobot) {
            $nilai = strtolower(trim($batik->$atribut ?? ''));
            if ($nilai === '') continue;

            $token = $atribut . ':' . $nilai;
            $vektor[$token] = $bobot;
        }

        return $vektor;
    }

    protected static function cosineSimilarity(array $vektorA, array $vektorB): float
    {
        $dotProduct = 0;
        foreach ($vektorA as $token => $bobotA) {
            if (isset($vektorB[$token])) {
                $dotProduct += $bobotA * $vektorB[$token];
            }
        }

        $normA = sqrt(array_sum(array_map(fn($b) => $b * $b, $vektorA)));
        $normB = sqrt(array_sum(array_map(fn($b) => $b * $b, $vektorB)));

        if ($normA == 0 || $normB == 0) return 0;

        return $dotProduct / ($normA * $normB);
    }

    public static function rekomendasikan(Batik $batik, int $limit = 3): Collection
    {
        $vektorTarget = self::buatVektor($batik);

        $kandidat = Batik::where('id', '!=', $batik->id)->get();

        $hasil = $kandidat->map(function ($item) use ($vektorTarget) {
            $vektorItem = self::buatVektor($item);
            $skor = round(self::cosineSimilarity($vektorTarget, $vektorItem), 3);

            $item->skor_kemiripan = $skor;
            $item->interpretasi = self::interpretasi($skor);

            return $item;
        });

        return $hasil
            ->sortByDesc('skor_kemiripan')
            ->filter(fn($item) => $item->skor_kemiripan > 0)
            ->take($limit)
            ->values();
    }

    /**
     * Ubah nilai skor kemiripan (0.00 - 1.00) menjadi label interpretasi
     * sesuai Tabel 3.6 pada skripsi.
     */
    public static function interpretasi(float $skor): string
    {
        return match (true) {
            $skor <= 0.20 => 'Sangat Rendah',
            $skor <= 0.40 => 'Rendah',
            $skor <= 0.60 => 'Sedang',
            $skor <= 0.80 => 'Tinggi',
            default       => 'Sangat Tinggi',
        };
    }
}