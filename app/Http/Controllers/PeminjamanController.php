<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->latest()->get();
        return view('admin.peminjaman', compact('peminjaman'));
    }

    public function setujui($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->update(['status' => 'dipinjam']);
        Buku::where('id', $pinjam->book_id)->decrement('stok');

        return redirect('/admin')->with('flash_message', 'Peminjaman berhasil disetujui!')->with('flash_type', 'success');
    }

    public function tolak($id)
    {
        Peminjaman::findOrFail($id)->update(['status' => 'ditolak']);
        return redirect('/admin')->with('flash_message', 'Peminjaman ditolak.')->with('flash_type', 'warning');
    }

    public function kembali($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->update([
            'status'                    => 'dikembalikan',
            'tanggal_kembali_realisasi' => now()->format('Y-m-d'),
        ]);
        Buku::where('id', $pinjam->book_id)->increment('stok');

        return redirect('/admin')->with('flash_message', 'Buku berhasil dikembalikan!')->with('flash_type', 'success');
    }

    public function ajukan(Request $request)
    {
        $request->validate([
            'book_id'         => 'required|exists:books,id',
            'tanggal_kembali' => 'required|date|after:today',
        ]);

        $buku = Buku::findOrFail($request->book_id);
        if ($buku->stok <= 0) {
            return redirect('/mahasiswa')->with('flash_message', 'Stok buku habis!')->with('flash_type', 'danger');
        }

        Peminjaman::create([
            'user_id'                 => session('user_id'),
            'book_id'                 => $request->book_id,
            'tanggal_pinjam'          => now()->format('Y-m-d'),
            'tanggal_kembali_rencana' => $request->tanggal_kembali,
            'status'                  => 'diajukan',
        ]);

        return redirect('/mahasiswa')->with('flash_message', 'Peminjaman berhasil diajukan!')->with('flash_type', 'success');
    }

    public function tambah()
    {
        $users = User::where('role', 'mahasiswa')->get();
        $buku  = Buku::where('stok', '>', 0)->get();
        return view('admin.create_peminjaman', compact('users', 'buku'));
    }

    public function prosessAdmin(Request $request)
    {
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'book_id'         => 'required|exists:books,id',
            'tanggal_kembali' => 'required|date|after:today',
        ]);

        $buku = Buku::findOrFail($request->book_id);
        if ($buku->stok <= 0) {
            return redirect('/peminjaman/tambah')->with('flash_message', 'Stok buku habis!')->with('flash_type', 'danger');
        }

        Peminjaman::create([
            'user_id'                 => $request->user_id,
            'book_id'                 => $request->book_id,
            'tanggal_pinjam'          => now()->format('Y-m-d'),
            'tanggal_kembali_rencana' => $request->tanggal_kembali,
            'status'                  => 'dipinjam',
        ]);
        $buku->decrement('stok');

        return redirect('/admin')->with('flash_message', 'Peminjaman berhasil diproses!')->with('flash_type', 'success');
    }
}
