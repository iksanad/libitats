<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('admin.buku', compact('buku'));
    }

    public function form($id = null)
    {
        $buku = $id ? Buku::findOrFail($id) : null;
        return view('admin.form_buku', compact('buku'));
    }

    public function katalog()
    {
        $buku = Buku::all();
        return view('katalog', compact('buku'));
    }

    public function cari(Request $request)
    {
        $keyword = $request->keyword ?? '';
        $buku = Buku::where('judul', 'LIKE', "%{$keyword}%")
                    ->orWhere('pengarang', 'LIKE', "%{$keyword}%")
                    ->get();
        return view('katalog', compact('buku'));
    }

    public function tambah(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:200',
            'pengarang' => 'required|string|max:100',
            'penerbit'  => 'required|string|max:100',
            'tahun'     => 'required|numeric|min:1900|max:' . date('Y'),
            'stok'      => 'required|numeric|min:0',
        ]);

        $gambar = $this->uploadGambar($request);

        Buku::create([
            'judul'     => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit'  => $request->penerbit,
            'tahun'     => $request->tahun,
            'stok'      => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar'    => $gambar,
        ]);

        return redirect('/buku')->with('flash_message', 'Buku berhasil ditambahkan!')->with('flash_type', 'success');
    }

    public function ubah(Request $request)
    {
        $buku = Buku::findOrFail($request->id);

        $gambar = $request->hasFile('gambar')
            ? $this->uploadGambar($request)
            : $request->gambarLama;

        $buku->update([
            'judul'     => $request->judul,
            'pengarang' => $request->pengarang,
            'penerbit'  => $request->penerbit,
            'tahun'     => $request->tahun,
            'stok'      => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar'    => $gambar,
        ]);

        return redirect('/buku')->with('flash_message', 'Buku berhasil diubah!')->with('flash_type', 'success');
    }

    public function hapus($id)
    {
        Buku::findOrFail($id)->delete();
        return redirect('/buku')->with('flash_message', 'Buku berhasil dihapus!')->with('flash_type', 'success');
    }

    private function uploadGambar(Request $request)
    {
        if (!$request->hasFile('gambar')) {
            return 'default.jpg';
        }

        $request->validate([
            'gambar' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $file     = $request->file('gambar');
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('img'), $filename);

        return $filename;
    }
}
