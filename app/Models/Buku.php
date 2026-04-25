<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'books';

    protected $fillable = [
        'judul', 'pengarang', 'penerbit', 'tahun', 'stok', 'deskripsi', 'gambar',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'book_id');
    }
}
