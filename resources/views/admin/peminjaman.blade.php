@extends('layouts.main')
@section('title', 'Daftar Peminjaman - Perpustakaan Kampus')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-3">
    <div>
        <h3 class="text-2xl font-bold text-brand-dark">Daftar Peminjaman</h3>
        <p class="text-sm text-gray-500 mt-1">Kelola transaksi peminjaman buku mahasiswa</p>
    </div>
    <a href="{{ url('/peminjaman/tambah') }}" class="inline-flex items-center bg-brand hover:bg-brand-dark text-white font-semibold py-2.5 px-5 rounded-lg shadow-sm transition">
        <i class="fas fa-plus mr-2"></i> Input Peminjaman Baru
    </a>
</div>

<div class="bg-white rounded-xl shadow-md border border-brand-bg overflow-hidden">
    <div class="bg-brand-dark px-6 py-3 flex items-center gap-2">
        <i class="fas fa-hand-holding-heart text-brand-highlight"></i>
        <span class="text-brand-highlight font-semibold text-sm">Data Peminjaman</span>
    </div>
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-brand-bg table-datatable" id="tabelPeminjaman">
                <thead class="bg-brand-bg">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">No</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Nama Peminjam</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Buku</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Tgl Pinjam</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Tgl Kembali (Rencana)</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-bold text-brand-dark uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-4 py-3 text-center text-xs font-bold text-brand-dark uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-brand-bg/50">
                    @forelse($peminjaman as $no => $pinjam)
                    <tr class="hover:bg-brand-bg/30 transition">
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $no + 1 }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-semibold text-brand-dark">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8 rounded-full bg-brand-highlight flex items-center justify-center text-brand-dark">
                                    <i class="fas fa-user text-xs"></i>
                                </div>
                                <div class="ml-3">{{ $pinjam->user->nama ?? '-' }}</div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">
                            <div class="flex items-center">
                                <i class="fas fa-book text-brand-accent mr-2 text-xs"></i>
                                {{ $pinjam->buku->judul ?? '-' }}
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                            <i class="far fa-calendar-alt mr-1 text-brand-accent text-xs"></i> {{ $pinjam->tanggal_pinjam }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                            <i class="far fa-calendar-check mr-1 text-brand-accent text-xs"></i> {{ $pinjam->tanggal_kembali_rencana }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if($pinjam->status === 'diajukan')
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">Diajukan</span>
                            @elseif($pinjam->status === 'dipinjam')
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-brand-highlight text-brand-dark border border-brand-accent/30">Dipinjam</span>
                            @elseif($pinjam->status === 'dikembalikan')
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 border border-green-200">Dikembalikan</span>
                            @else
                                <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800 border border-red-200">Ditolak</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-center text-sm font-medium">
                            @if($pinjam->status === 'diajukan')
                                <div class="flex justify-center gap-2">
                                    <a href="{{ url('/peminjaman/setujui/' . $pinjam->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg text-white bg-green-600 hover:bg-green-700 transition shadow-sm"
                                       onclick="return confirm('Setujui peminjaman ini?');">
                                        <i class="fas fa-check mr-1"></i> Terima
                                    </a>
                                    <a href="{{ url('/peminjaman/tolak/' . $pinjam->id) }}"
                                       class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg text-white bg-red-600 hover:bg-red-700 transition shadow-sm"
                                       onclick="return confirm('Tolak peminjaman ini?');">
                                        <i class="fas fa-times mr-1"></i> Tolak
                                    </a>
                                </div>
                            @elseif($pinjam->status === 'dipinjam')
                                <a href="{{ url('/peminjaman/kembali/' . $pinjam->id) }}"
                                   class="inline-flex items-center px-3 py-1.5 text-xs font-semibold rounded-lg text-white bg-brand-accent hover:bg-brand transition shadow-sm"
                                   onclick="return confirm('Tandai buku sudah dikembalikan?');">
                                    <i class="fas fa-undo mr-1"></i> Dikembalikan
                                </a>
                            @else
                                <span class="text-xs text-gray-400 italic">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">
                            <i class="fas fa-inbox text-brand-bg text-4xl mb-3 block"></i>
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
