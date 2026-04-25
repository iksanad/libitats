@extends('layouts.main')
@section('title', 'Dashboard Mahasiswa - Perpustakaan Kampus')

@section('content')

{{-- Welcome Banner --}}
<div class="mb-6">
    <div class="bg-brand-dark text-white rounded-xl shadow-md px-6 py-4 flex items-center gap-4">
        <div class="w-12 h-12 rounded-full bg-brand-accent/30 flex items-center justify-center flex-shrink-0">
            <i class="fas fa-user-graduate text-brand-highlight text-2xl"></i>
        </div>
        <div>
            <p class="text-brand-highlight/80 text-sm font-medium">Mahasiswa</p>
            <p class="text-white font-bold text-lg">Selamat Datang, <span class="text-brand-highlight">{{ session('nama') }}</span></p>
        </div>
    </div>
</div>

{{-- Peringatan Keterlambatan --}}
@foreach($riwayat as $r)
    @if($r->status === 'dipinjam' && $r->tanggal_kembali_rencana < now()->format('Y-m-d'))
        <div class="flex items-start gap-3 bg-red-100 border border-red-300 text-red-800 rounded-xl px-5 py-4 mb-4 shadow-sm">
            <i class="fas fa-exclamation-triangle text-red-500 text-xl mt-0.5 flex-shrink-0"></i>
            <div>
                <p class="font-bold text-sm">PERINGATAN: Buku Terlambat Dikembalikan!</p>
                <p class="text-sm mt-0.5">
                    Buku <em>&ldquo;{{ $r->buku->judul ?? '-' }}&rdquo;</em>
                    sudah lewat batas waktu pengembalian
                    <strong>({{ $r->tanggal_kembali_rencana }})</strong>.
                    Harap segera dikembalikan!
                </p>
            </div>
        </div>
    @endif
@endforeach

{{-- CTA Katalog --}}
<div class="bg-gradient-to-r from-brand to-brand-dark rounded-xl shadow-md p-6 mb-6 flex flex-col md:flex-row items-center justify-between gap-4">
    <div>
        <h3 class="text-white font-bold text-xl mb-1">Mau pinjam buku apa hari ini?</h3>
        <p class="text-brand-highlight/80 text-sm">Temukan buku favoritmu di katalog perpustakaan.</p>
    </div>
    <a href="{{ url('/buku/katalog') }}"
       class="inline-flex items-center gap-2 bg-brand-highlight text-brand-dark hover:bg-white hover:text-brand font-bold py-2.5 px-6 rounded-lg shadow transition flex-shrink-0">
        <i class="fas fa-search"></i> Lihat Katalog Buku
    </a>
</div>

{{-- Riwayat Peminjaman --}}
<div class="bg-white rounded-xl shadow-md border border-brand-bg overflow-hidden">
    <div class="bg-brand-dark px-6 py-3 flex items-center gap-2">
        <i class="fas fa-history text-brand-highlight"></i>
        <span class="text-brand-highlight font-semibold text-sm">Status Peminjaman Saya</span>
    </div>
    <div class="p-6">
        @if($riwayat->isEmpty())
            <div class="flex flex-col items-center justify-center py-10 text-center">
                <i class="fas fa-book-open text-brand-bg text-5xl mb-3"></i>
                <p class="text-gray-500 font-medium">Anda belum memiliki riwayat peminjaman.</p>
                <p class="text-gray-400 text-sm mt-1">Mulai pinjam buku dari katalog perpustakaan.</p>
                <a href="{{ url('/buku/katalog') }}" class="mt-4 inline-flex items-center gap-2 bg-brand text-white hover:bg-brand-dark font-semibold py-2 px-5 rounded-lg text-sm transition">
                    <i class="fas fa-book"></i> Lihat Katalog
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-brand-bg table-datatable" id="tabelRiwayat">
                    <thead class="bg-brand-bg">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">No</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Judul Buku</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Tgl Pinjam</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Tgl Kembali (Rencana)</th>
                            <th class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-brand-bg/50">
                        @foreach($riwayat as $no => $r)
                        <tr class="hover:bg-brand-bg/30 transition {{ $r->status === 'dipinjam' && $r->tanggal_kembali_rencana < now()->format('Y-m-d') ? 'bg-red-50' : '' }}">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $no + 1 }}</td>
                            <td class="px-4 py-3 text-sm font-semibold text-brand-dark">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-book text-brand-accent text-xs flex-shrink-0"></i>
                                    {{ $r->buku->judul ?? '-' }}
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                <i class="far fa-calendar-alt mr-1 text-brand-accent text-xs"></i>
                                {{ $r->tanggal_pinjam }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                <i class="far fa-calendar-check mr-1 text-brand-accent text-xs"></i>
                                {{ $r->tanggal_kembali_rencana }}
                                @if($r->status === 'dipinjam' && $r->tanggal_kembali_rencana < now()->format('Y-m-d'))
                                    <span class="ml-1 text-xs text-red-600 font-bold">(Terlambat!)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($r->status === 'diajukan')
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                        <i class="fas fa-clock mr-1"></i> Diajukan
                                    </span>
                                @elseif($r->status === 'dipinjam')
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-brand-highlight text-brand-dark border border-brand-accent/30">
                                        <i class="fas fa-book-reader mr-1"></i> Dipinjam
                                    </span>
                                @elseif($r->status === 'dikembalikan')
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 border border-green-200">
                                        <i class="fas fa-check mr-1"></i> Dikembalikan
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800 border border-red-200">
                                        <i class="fas fa-times mr-1"></i> Ditolak
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
