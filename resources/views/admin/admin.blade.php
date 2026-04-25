@extends('layouts.main')
@section('title', 'Dashboard Admin - Perpustakaan Kampus')

@section('content')
{{-- Welcome Banner --}}
<div class="mb-6">
    <div class="bg-brand-dark text-white rounded-xl shadow-md px-6 py-4 flex items-center gap-4">
        <div class="w-12 h-12 rounded-full bg-brand-accent/30 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-user-shield text-brand-highlight text-2xl"></i>
        </div>
        <div>
            <p class="text-brand-highlight/80 text-sm font-medium">Administrator</p>
            <p class="text-white font-bold text-lg">Selamat Datang, <span class="text-brand-highlight">{{ session('nama') }}</span></p>
        </div>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    {{-- Total Buku --}}
    <div class="bg-white rounded-xl shadow-md border border-brand-bg overflow-hidden relative group hover:shadow-lg transition-shadow">
        <div class="bg-brand px-5 py-4 flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-book text-white text-lg"></i>
            </div>
            <h3 class="text-white font-semibold text-base">Jumlah Buku</h3>
        </div>
        <div class="px-5 py-5">
            <h5 class="text-5xl font-extrabold text-brand-dark mb-2">{{ $total_buku }}</h5>
            <p class="text-gray-500 text-sm mb-4">Total judul buku dalam koleksi.</p>
            <a href="{{ url('/buku') }}" class="inline-flex items-center text-sm font-semibold text-brand hover:text-brand-dark transition">
                Kelola Buku <i class="fas fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>
    </div>

    {{-- Sedang Dipinjam --}}
    <div class="bg-white rounded-xl shadow-md border border-brand-bg overflow-hidden relative group hover:shadow-lg transition-shadow">
        <div class="bg-brand-accent px-5 py-4 flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-hand-holding-heart text-white text-lg"></i>
            </div>
            <h3 class="text-white font-semibold text-base">Sedang Dipinjam</h3>
        </div>
        <div class="px-5 py-5">
            <h5 class="text-5xl font-extrabold text-brand-dark mb-2">{{ $active_loans }}</h5>
            <p class="text-gray-500 text-sm mb-4">Buku yang sedang dipinjam mahasiswa.</p>
            <a href="{{ url('/peminjaman') }}" class="inline-flex items-center text-sm font-semibold text-brand-accent hover:text-brand transition">
                Lihat Detail <i class="fas fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>
    </div>

    {{-- Terlambat --}}
    <div class="bg-white rounded-xl shadow-md border border-brand-bg overflow-hidden relative group hover:shadow-lg transition-shadow">
        <div class="bg-red-600 px-5 py-4 flex items-center gap-3">
            <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-white text-lg"></i>
            </div>
            <h3 class="text-white font-semibold text-base">Terlambat Pengembalian</h3>
        </div>
        <div class="px-5 py-5">
            <h5 class="text-5xl font-extrabold text-brand-dark mb-2">{{ $overdue_loans }}</h5>
            <p class="text-gray-500 text-sm mb-4">Peminjaman melewati batas waktu.</p>
            <a href="{{ url('/peminjaman') }}" class="inline-flex items-center text-sm font-semibold text-red-600 hover:text-red-800 transition">
                Cek Peminjaman <i class="fas fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <a href="{{ url('/buku/form') }}" class="flex items-center gap-4 bg-white hover:bg-brand-highlight/10 border border-brand-bg hover:border-brand-highlight rounded-xl p-4 shadow-sm transition group">
        <div class="w-12 h-12 bg-brand/10 rounded-lg flex items-center justify-center group-hover:bg-brand/20 transition">
            <i class="fas fa-plus-circle text-brand text-xl"></i>
        </div>
        <div>
            <p class="font-semibold text-brand-dark">Tambah Buku Baru</p>
            <p class="text-sm text-gray-500">Tambahkan koleksi buku perpustakaan</p>
        </div>
        <i class="fas fa-chevron-right text-brand-bg ml-auto group-hover:text-brand transition"></i>
    </a>
    <a href="{{ url('/peminjaman/tambah') }}" class="flex items-center gap-4 bg-white hover:bg-brand-highlight/10 border border-brand-bg hover:border-brand-highlight rounded-xl p-4 shadow-sm transition group">
        <div class="w-12 h-12 bg-brand-accent/10 rounded-lg flex items-center justify-center group-hover:bg-brand-accent/20 transition">
            <i class="fas fa-file-alt text-brand-accent text-xl"></i>
        </div>
        <div>
            <p class="font-semibold text-brand-dark">Input Peminjaman</p>
            <p class="text-sm text-gray-500">Tambah transaksi peminjaman buku</p>
        </div>
        <i class="fas fa-chevron-right text-brand-bg ml-auto group-hover:text-brand-accent transition"></i>
    </a>
</div>
@endsection
