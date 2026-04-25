<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;

class MahasiswaController extends Controller
{
    public function index()
    {
        $riwayat = Peminjaman::with('buku')
                             ->where('user_id', session('user_id'))
                             ->latest()
                             ->get();

        return view('mahasiswa.mahasiswa', compact('riwayat'));
    }
}
