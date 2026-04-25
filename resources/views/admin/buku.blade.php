@extends('layouts.main')
@section('title', 'Daftar Buku - Perpustakaan Kampus')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3">
    <div>
        <h3 class="text-xl md:text-2xl font-bold text-brand-dark">Daftar Buku</h3>
        <p class="text-sm text-gray-500 mt-1">Kelola seluruh koleksi buku perpustakaan</p>
    </div>
    <a href="{{ url('/buku/form') }}" class="inline-flex items-center bg-brand hover:bg-brand-dark text-white font-semibold py-2 md:py-2.5 px-4 md:px-5 rounded-lg shadow-sm transition text-sm">
        <i class="fas fa-plus mr-2"></i> Tambah Buku
    </a>
</div>

<div class="bg-white rounded-xl shadow-md border border-brand-bg overflow-hidden">
    <div class="bg-brand-dark px-4 md:px-6 py-3 flex items-center gap-2">
        <i class="fas fa-book text-brand-highlight"></i>
        <span class="text-brand-highlight font-semibold text-sm">Koleksi Buku</span>
    </div>
    <div class="p-3 md:p-6">
        {{-- Scroll hint on mobile --}}
        <p class="text-xs text-gray-400 mb-2 flex items-center gap-1 lg:hidden">
            <i class="fas fa-hand-point-right text-brand-accent"></i> Geser tabel untuk melihat lebih banyak kolom
        </p>
        <div class="overflow-x-auto table-scroll-hint rounded-lg">
            <table class="min-w-full divide-y divide-brand-bg table-datatable" id="tabelBuku">
                <thead class="bg-brand-bg">
                    <tr>
                        <th scope="col" class="px-3 md:px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">No</th>
                        <th scope="col" class="px-3 md:px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider hidden sm:table-cell">Gambar</th>
                        <th scope="col" class="px-3 md:px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Judul</th>
                        <th scope="col" class="px-3 md:px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider hidden lg:table-cell">Deskripsi</th>
                        <th scope="col" class="px-3 md:px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider hidden md:table-cell">Pengarang & Penerbit</th>
                        <th scope="col" class="px-3 md:px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Stok</th>
                        <th scope="col" class="px-3 md:px-4 py-3 text-center text-xs font-bold text-brand-dark uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-brand-bg/50">
                    @forelse($buku as $no => $b)
                    <tr class="hover:bg-brand-bg/30 transition">
                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $no + 1 }}</td>
                        <td class="px-3 md:px-4 py-3 whitespace-nowrap hidden sm:table-cell">
                            @php
                                $imgSrc = !empty($b->gambar) && file_exists(public_path('img/' . $b->gambar))
                                    ? asset('img/' . $b->gambar)
                                    : asset('img/default.jpg');
                            @endphp
                            <img src="{{ $imgSrc }}"
                                 class="w-9 h-12 md:w-10 md:h-14 object-cover rounded-md shadow-sm border border-brand-bg"
                                 alt="{{ $b->judul }}"
                                 onerror="this.onerror=null;this.src='https://placehold.co/50x70?text=No+Img';">
                        </td>
                        <td class="px-3 md:px-4 py-3 text-sm font-semibold text-brand-dark max-w-[150px] md:max-w-none">
                            <span class="block truncate">{{ $b->judul }}</span>
                            {{-- Show author on mobile since the column is hidden --}}
                            <span class="text-xs text-gray-400 font-normal md:hidden block mt-0.5 truncate">{{ $b->pengarang }}</span>
                        </td>
                        <td class="px-3 md:px-4 py-3 text-sm text-gray-500 max-w-xs truncate hidden lg:table-cell">{{ Str::limit($b->deskripsi ?? '', 50) }}</td>
                        <td class="px-3 md:px-4 py-3 text-sm text-gray-500 hidden md:table-cell">
                            <div class="flex items-center gap-1"><i class="fas fa-user-edit w-4 text-brand-accent text-xs"></i> {{ $b->pengarang }}</div>
                            <div class="flex items-center gap-1 mt-1"><i class="fas fa-building w-4 text-brand-accent text-xs"></i> {{ $b->penerbit }}</div>
                        </td>
                        <td class="px-3 md:px-4 py-3 whitespace-nowrap">
                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-bold rounded-full
                                {{ $b->stok > 0 ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200' }}">
                                {{ $b->stok }}
                                <span class="hidden sm:inline ml-1">{{ $b->stok > 0 ? 'ada' : 'habis' }}</span>
                            </span>
                        </td>
                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-center text-sm font-medium">
                            <div class="flex flex-col sm:flex-row justify-center gap-1.5">
                                <a href="{{ url('/buku/form/' . $b->id) }}" class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-semibold rounded-lg text-white bg-brand-accent hover:bg-brand transition shadow-sm">
                                    <i class="fas fa-edit sm:mr-1"></i><span class="hidden sm:inline">Ubah</span>
                                </a>
                                <a href="{{ url('/buku/hapus/' . $b->id) }}"
                                   class="inline-flex items-center justify-center px-2.5 py-1.5 text-xs font-semibold rounded-lg text-white bg-red-600 hover:bg-red-700 transition shadow-sm"
                                   onclick="return confirm('Yakin ingin menghapus buku ini?');">
                                    <i class="fas fa-trash sm:mr-1"></i><span class="hidden sm:inline">Hapus</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">
                            <i class="fas fa-book-open text-brand-bg text-4xl mb-3 block"></i>
                            Belum ada data buku dalam koleksi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
