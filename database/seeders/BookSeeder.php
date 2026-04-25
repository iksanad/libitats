<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Buku::create([
            'judul' => 'Belajar Laravel 9',
            'pengarang' => 'Penulis A',
            'penerbit' => 'Penerbit X',
            'tahun' => 2022,
            'stok' => 10,
            'deskripsi' => 'Buku panduan belajar Laravel 9 untuk pemula.',
        ]);

        Buku::create([
            'judul' => 'Pemrograman PHP Modern',
            'pengarang' => 'Penulis B',
            'penerbit' => 'Penerbit Y',
            'tahun' => 2021,
            'stok' => 5,
            'deskripsi' => 'Eksplorasi fitur-fitur baru di PHP 8.',
        ]);
    }
}
