<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;

class HomeController extends Controller
{
    public function index()
    {
        $count_buku   = Buku::count();
        $count_mhs    = User::where('role', 'mahasiswa')->count();
        $count_pinjam = Peminjaman::whereMonth('tanggal_pinjam', now()->month)
                                  ->whereYear('tanggal_pinjam', now()->year)
                                  ->count();

        return view('home', compact('count_buku', 'count_mhs', 'count_pinjam'));
    }
}
