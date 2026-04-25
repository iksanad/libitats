@extends('layouts.main')
@section('title', 'Input Peminjaman - Perpustakaan Kampus')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-3">
    <div>
        <h3 class="text-2xl font-bold text-brand-dark">Tambah Peminjaman (Admin)</h3>
        <p class="text-sm text-gray-500 mt-1">Input transaksi peminjaman buku untuk mahasiswa</p>
    </div>
    <a href="{{ url('/peminjaman') }}" class="inline-flex items-center bg-brand-neutral hover:bg-brand-bg text-brand-dark border border-brand-bg font-semibold py-2.5 px-5 rounded-lg shadow-sm transition">
        <i class="fas fa-arrow-left mr-2"></i> Kembali
    </a>
</div>

<div class="bg-white rounded-xl shadow-md border border-brand-bg overflow-hidden max-w-2xl">
    <div class="bg-brand-dark px-6 py-3 flex items-center gap-2">
        <i class="fas fa-file-alt text-brand-highlight"></i>
        <span class="text-brand-highlight font-semibold text-sm">Form Peminjaman</span>
    </div>
    <div class="p-6">
        <form action="{{ url('/peminjaman/prosessAdmin') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="user_id" class="block text-sm font-semibold text-brand-dark mb-1">Pilih Mahasiswa <span class="text-red-500">*</span></label>
                <select name="user_id" id="user_id" required
                        class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40">
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->nama }} ({{ $u->username }})
                        </option>
                    @endforeach
                </select>
                <p class="mt-2 text-sm text-gray-500">
                    Jika mahasiswa belum terdaftar,
                    <a href="{{ url('/auth/register') }}" target="_blank" class="font-semibold text-brand-accent hover:text-brand transition">Daftarkan Di Sini</a>.
                </p>
            </div>

            <div>
                <label for="book_id" class="block text-sm font-semibold text-brand-dark mb-1">Pilih Buku <span class="text-red-500">*</span></label>
                <select name="book_id" id="book_id" required
                        class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40">
                    <option value="">-- Pilih Buku --</option>
                    @foreach($buku as $b)
                        <option value="{{ $b->id }}" {{ old('book_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->judul }} (Stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tanggal_kembali" class="block text-sm font-semibold text-brand-dark mb-1">Tanggal Kembali <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                       value="{{ old('tanggal_kembali') }}"
                       min="{{ now()->addDay()->format('Y-m-d') }}" required
                       class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40">
            </div>

            <div class="flex gap-3 pt-5 border-t border-brand-bg">
                <button type="submit" class="flex-1 flex justify-center items-center px-5 py-2.5 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-brand hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand transition">
                    <i class="fas fa-save mr-2"></i> Proses Peminjaman
                </button>
                <a href="{{ url('/admin') }}" class="px-5 py-2.5 border border-brand-bg rounded-lg shadow-sm text-sm font-semibold text-brand-dark bg-brand-neutral hover:bg-brand-bg transition flex items-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
