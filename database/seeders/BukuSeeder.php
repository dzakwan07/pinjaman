<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $buku = [
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang',
                'tahun' => 2005,
                'stok' => 5,
            ],
            [
                'judul' => 'Pulang Pergi',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Sabuk Nusantara',
                'tahun' => 2009,
                'stok' => 3,
            ],
            [
                'judul' => 'Saat Kita Masih Bersama',
                'penulis' => 'Carrie Artinya',
                'penerbit' => 'Gramedia',
                'tahun' => 2019,
                'stok' => 7,
            ],
            [
                'judul' => 'Bumi',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Sabuk Nusantara',
                'tahun' => 2014,
                'stok' => 4,
            ],
            [
                'judul' => 'Sang Pemimpi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang',
                'tahun' => 2006,
                'stok' => 6,
            ],
            [
                'judul' => 'Edensor',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang',
                'tahun' => 2007,
                'stok' => 3,
            ],
            [
                'judul' => 'Ketika Cinta Bertasbih',
                'penulis' => 'Habiburrahman El Shirazy',
                'penerbit' => 'Barokah',
                'tahun' => 2007,
                'stok' => 5,
            ],
            [
                'judul' => 'Ayat-Ayat Cinta',
                'penulis' => 'Habiburrahman El Shirazy',
                'penerbit' => 'Barokah',
                'tahun' => 2004,
                'stok' => 8,
            ],
            [
                'judul' => 'Rindu',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Sabuk Nusantara',
                'tahun' => 2012,
                'stok' => 4,
            ],
            [
                'judul' => 'Bulan',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Sabuk Nusantara',
                'tahun' => 2015,
                'stok' => 6,
            ],
            [
                'judul' => 'Tentang Kamu',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Sabuk Nusantara',
                'tahun' => 2016,
                'stok' => 5,
            ],
            [
                'judul' => 'Garuda Pancasila',
                'penulis' => 'Dedi Gunawan',
                'penerbit' => 'Andi',
                'tahun' => 2010,
                'stok' => 3,
            ],
            [
                'judul' => 'Negeri Angin',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang',
                'tahun' => 2012,
                'stok' => 4,
            ],
            [
                'judul' => 'Cahaya',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Sabuk Nusantara',
                'tahun' => 2017,
                'stok' => 7,
            ],
            [
                'judul' => 'Rumah Dalam Hati',
                'penulis' => 'Tere Liye',
                'penerbit' => 'Sabuk Nusantara',
                'tahun' => 2013,
                'stok' => 5,
            ],
        ];

        foreach ($buku as $book) {
            Buku::create($book);
        }
    }
}
