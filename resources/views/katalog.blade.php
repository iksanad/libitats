@extends('layouts.main')
@section('title', 'Katalog Buku - Perpustakaan Kampus')

@section('content')

{{-- Page Header --}}
<div class="mb-6">
    <h3 class="text-2xl font-bold text-brand-dark">Katalog Buku</h3>
    <p class="text-sm text-gray-500 mt-1">Temukan dan pinjam buku favoritmu dari koleksi perpustakaan</p>
</div>

{{-- Search Bar --}}
<div class="bg-white rounded-xl shadow-sm border border-brand-bg p-4 mb-6">
    <form action="{{ url('/buku/cari') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
        @csrf
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-brand-accent">
                <i class="fas fa-search text-sm"></i>
            </span>
            <input class="w-full pl-10 pr-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40 text-sm"
                   type="search" placeholder="Cari buku berdasarkan judul atau pengarang..."
                   name="keyword" aria-label="Search" value="{{ request('keyword') }}">
        </div>
        <button class="inline-flex items-center justify-center gap-2 bg-brand hover:bg-brand-dark text-white font-semibold py-2.5 px-6 rounded-lg transition shadow-sm text-sm" type="submit">
            <i class="fas fa-search"></i> Cari
        </button>
        @if(request()->has('keyword') || request()->is('buku/cari'))
            <a href="{{ url('/buku/katalog') }}" class="inline-flex items-center justify-center gap-2 bg-brand-neutral hover:bg-brand-bg text-brand-dark border border-brand-bg font-semibold py-2.5 px-4 rounded-lg transition text-sm">
                <i class="fas fa-times"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- Alpine.js Reactive Container for Modals --}}
<div x-data="{
    showDetail: false,
    showPinjam: false,
    detailJudul: '',
    detailDeskripsi: '',
    pinjamId: '',
    pinjamJudul: '',
    openDetail(judul, deskripsi) {
        this.detailJudul = judul;
        this.detailDeskripsi = deskripsi;
        this.showDetail = true;
    },
    openPinjam(id, judul) {
        this.pinjamId = id;
        this.pinjamJudul = judul;
        this.showPinjam = true;
    }
}">

    {{-- Book Grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-8">
        @forelse($buku as $b)
        @php
            $img = !empty($b->gambar) && file_exists(public_path('img/' . $b->gambar))
                ? asset('img/' . $b->gambar)
                : asset('img/default.jpg');
        @endphp
        <div class="bg-white rounded-xl shadow-sm border border-brand-bg overflow-hidden flex flex-col group hover:shadow-md hover:-translate-y-1 transition-all duration-200">
            {{-- Book Cover --}}
            <div class="relative overflow-hidden" style="height: 200px;">
                <img src="{{ $img }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                     alt="{{ $b->judul }}"
                     onerror="this.onerror=null;this.src='https://placehold.co/200x280?text=No+Image';">
                {{-- Stok Badge --}}
                <div class="absolute top-2 right-2">
                    <span class="px-2 py-0.5 text-xs font-bold rounded-full shadow
                        {{ $b->stok > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-700' }}">
                        {{ $b->stok > 0 ? 'Tersedia' : 'Habis' }}
                    </span>
                </div>
            </div>

            {{-- Book Info --}}
            <div class="p-3 flex flex-col flex-1">
                <h5 class="font-bold text-brand-dark text-sm leading-tight mb-1 line-clamp-2">{{ $b->judul }}</h5>
                <p class="text-brand-accent text-xs font-medium mb-1 truncate">{{ $b->pengarang }}</p>
                <div class="text-xs text-gray-400 mb-3 space-y-0.5">
                    <p class="truncate"><i class="fas fa-building mr-1"></i>{{ $b->penerbit }}</p>
                    <p><i class="fas fa-calendar mr-1"></i>{{ $b->tahun }}</p>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-auto flex flex-col gap-1.5">
                    <button type="button"
                            @click="openDetail('{{ addslashes($b->judul) }}', '{{ addslashes($b->deskripsi ?? 'Tidak ada deskripsi.') }}')"
                            class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold bg-brand-bg hover:bg-brand-highlight text-brand-dark border border-brand-bg transition">
                        <i class="fas fa-info-circle"></i> Detail
                    </button>

                    @if(session('role') === 'mahasiswa')
                        @if($b->stok > 0)
                            <button type="button"
                                    @click="openPinjam('{{ $b->id }}', '{{ addslashes($b->judul) }}')"
                                    class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold bg-brand hover:bg-brand-dark text-white transition shadow-sm">
                                <i class="fas fa-hand-holding-heart"></i> Pinjam
                            </button>
                        @else
                            <button class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold bg-gray-100 text-gray-400 cursor-not-allowed" disabled>
                                <i class="fas fa-times-circle"></i> Stok Habis
                            </button>
                        @endif
                    @elseif(!session('user_id'))
                        <a href="{{ url('/auth') }}"
                           class="w-full inline-flex items-center justify-center gap-1.5 py-1.5 px-3 rounded-lg text-xs font-semibold bg-brand-accent hover:bg-brand text-white transition shadow-sm">
                            <i class="fas fa-sign-in-alt"></i> Login untuk Pinjam
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
            <div class="col-span-full">
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <i class="fas fa-search text-brand-bg text-5xl mb-4"></i>
                    <p class="text-gray-500 font-semibold text-lg">Tidak ada buku yang ditemukan.</p>
                    <p class="text-gray-400 text-sm mt-1">Coba gunakan kata kunci yang berbeda.</p>
                    <a href="{{ url('/buku/katalog') }}" class="mt-4 inline-flex items-center gap-2 bg-brand text-white hover:bg-brand-dark py-2 px-5 rounded-lg text-sm font-semibold transition">
                        <i class="fas fa-redo"></i> Tampilkan Semua
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    {{-- ============================================================ --}}
    {{-- Modal: Detail Buku --}}
    {{-- ============================================================ --}}
    <div x-show="showDetail" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-brand-dark/60 backdrop-blur-sm" @click="showDetail = false"></div>

        {{-- Modal Content --}}
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full mx-auto overflow-hidden"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100">
            <div class="bg-brand-dark px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fas fa-book text-brand-highlight text-lg"></i>
                    <h5 class="text-white font-bold text-base" x-text="detailJudul"></h5>
                </div>
                <button @click="showDetail = false" class="text-brand-highlight/70 hover:text-white transition text-xl leading-none">&times;</button>
            </div>
            <div class="p-6">
                <p class="text-brand-dark text-sm leading-relaxed" x-text="detailDeskripsi ? detailDeskripsi : 'Tidak ada deskripsi untuk buku ini.'"></p>
            </div>
            <div class="px-6 py-4 bg-brand-bg/30 border-t border-brand-bg flex justify-end">
                <button @click="showDetail = false"
                        class="inline-flex items-center gap-2 px-5 py-2 bg-brand-neutral hover:bg-brand-bg text-brand-dark font-semibold text-sm rounded-lg border border-brand-bg transition">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- Modal: Pinjam Buku (Mahasiswa Only) --}}
    {{-- ============================================================ --}}
    @if(session('role') === 'mahasiswa')
    <div x-show="showPinjam" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-brand-dark/60 backdrop-blur-sm" @click="showPinjam = false"></div>

        {{-- Modal Content --}}
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full mx-auto overflow-hidden"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100">
            <div class="bg-brand px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <i class="fas fa-hand-holding-heart text-brand-highlight text-lg"></i>
                    <h5 class="text-white font-bold text-base">Ajukan Peminjaman</h5>
                </div>
                <button @click="showPinjam = false" class="text-brand-highlight/70 hover:text-white transition text-xl leading-none">&times;</button>
            </div>
            <form action="{{ url('/peminjaman/ajukan') }}" method="POST">
                @csrf
                <div class="p-6 space-y-4">
                    <input type="hidden" name="book_id" :value="pinjamId">

                    <div class="bg-brand-bg/50 rounded-lg p-4 border border-brand-bg">
                        <p class="text-sm text-gray-500 mb-1">Buku yang akan dipinjam:</p>
                        <p class="font-bold text-brand-dark" x-text="pinjamJudul"></p>
                    </div>

                    <div>
                        <label for="tanggal_kembali_modal" class="block text-sm font-semibold text-brand-dark mb-1">
                            Tanggal Pengembalian (Rencana) <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_kembali" id="tanggal_kembali_modal" required
                               min="{{ now()->addDay()->format('Y-m-d') }}"
                               class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40">
                        <p class="text-xs text-gray-400 mt-1">Pilih tanggal rencana pengembalian buku.</p>
                    </div>
                </div>
                <div class="px-6 py-4 bg-brand-bg/30 border-t border-brand-bg flex justify-end gap-3">
                    <button type="button" @click="showPinjam = false"
                            class="px-5 py-2 bg-brand-neutral hover:bg-brand-bg text-brand-dark font-semibold text-sm rounded-lg border border-brand-bg transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2 bg-brand hover:bg-brand-dark text-white font-semibold text-sm rounded-lg shadow-sm transition">
                        <i class="fas fa-paper-plane"></i> Ajukan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>{{-- end x-data --}}
@endsection
