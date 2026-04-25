<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;

class AdminController extends Controller
{
    public function index()
    {
        $total_buku    = Buku::count();
        $active_loans  = Peminjaman::where('status', 'dipinjam')->count();
        $overdue_loans = Peminjaman::where('status', 'dipinjam')
                                   ->where('tanggal_kembali_rencana', '<', now()->format('Y-m-d'))
                                   ->count();

        return view('admin.admin', compact('total_buku', 'active_loans', 'overdue_loans'));
    }
}
