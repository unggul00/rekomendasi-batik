<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Batik; // Pastikan baris ini ada agar tidak error

class BatikSeeder extends Seeder
{
    public function run(): void
    {
        Batik::create([
            'nama_batik' => 'Kemeja Parang Cokelat',
            'deskripsi' => 'Batik motif parang klasik untuk acara formal.',
            'harga' => 250000,
            'motif' => 'Parang',
            'bahan' => 'Katun',
            'warna' => 'Cokelat',
            'kategori' => 'Pria',
            'gambar' => 'parang.jpg'
        ]);

        Batik::create([
            'nama_batik' => 'Tunik Megamendung Biru',
            'deskripsi' => 'Motif awan megamendung khas Cirebon.',
            'harga' => 180000,
            'motif' => 'Megamendung',
            'bahan' => 'Sutra',
            'warna' => 'Biru',
            'kategori' => 'Wanita',
            'gambar' => 'mega.jpg'
        ]);
        
        Batik::create([
            'nama_batik' => 'Kemeja Kawung Hitam',
            'deskripsi' => 'Motif kawung geometris warna hitam elegan.',
            'harga' => 220000,
            'motif' => 'Kawung',
            'bahan' => 'Katun',
            'warna' => 'Hitam',
            'kategori' => 'Pria',
            'gambar' => 'kawung.jpg'
        ]);
    }
}