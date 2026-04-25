@extends('layouts.main')
@section('title'){{ $buku ? 'Edit Buku' : 'Tambah Buku Baru' }} ' - Perpustakaan Kampus'@endsection

@section('content')
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-3">
    <div>
        <h3 class="text-2xl font-bold text-brand-dark">{{ $buku ? 'Edit Buku' : 'Tambah Buku Baru' }}</h3>
        <p class="text-sm text-gray-500 mt-1">{{ $buku ? 'Perbarui informasi buku yang ada' : 'Tambahkan buku baru ke dalam koleksi' }}</p>
    </div>
    <a href="{{ url('/buku') }}" class="inline-flex items-center bg-brand-neutral hover:bg-brand-bg text-brand-dark border border-brand-bg font-semibold py-2.5 px-5 rounded-lg shadow-sm transition">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Buku
    </a>
</div>

<div class="bg-white rounded-xl shadow-md border border-brand-bg overflow-hidden max-w-4xl">
    <div class="bg-brand-dark px-6 py-3 flex items-center gap-2">
        <i class="fas fa-{{ $buku ? 'edit' : 'plus-circle' }} text-brand-highlight"></i>
        <span class="text-brand-highlight font-semibold text-sm">{{ $buku ? 'Form Edit Buku' : 'Form Tambah Buku' }}</span>
    </div>
    <div class="p-6">
        <form action="{{ $buku ? url('/buku/ubah') : url('/buku/tambah') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @if($buku)
                <input type="hidden" name="id" value="{{ $buku->id }}">
                <input type="hidden" name="gambarLama" value="{{ $buku->gambar }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Gambar --}}
                <div class="col-span-1 md:col-span-2">
                    <label for="gambar" class="block text-sm font-semibold text-brand-dark mb-2">Gambar Buku</label>
                    <div class="flex items-start gap-6">
                        <div class="flex-shrink-0">
                            @if($buku && !empty($buku->gambar))
                                <img src="{{ asset('img/' . $buku->gambar) }}"
                                     alt="Current Image"
                                     class="w-28 h-40 object-cover rounded-lg border-2 border-brand-bg shadow-sm"
                                     id="previewGambar">
                            @else
                                <div class="w-28 h-40 bg-brand-bg rounded-lg border-2 border-dashed border-brand-accent/40 flex items-center justify-center" id="previewPlaceholder">
                                    <i class="fas fa-image text-brand-accent/40 text-3xl"></i>
                                </div>
                                <img src="" alt="Preview" id="previewGambar"
                                     class="hidden w-28 h-40 object-cover rounded-lg border-2 border-brand-bg shadow-sm">
                            @endif
                        </div>
                        <div class="flex-1">
                            <input type="file" id="gambar" name="gambar" accept="image/*"
                                   class="block w-full text-sm text-brand-dark file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-brand-highlight file:text-brand-dark hover:file:bg-brand-accent hover:file:text-white transition cursor-pointer">
                            <p class="mt-2 text-xs text-gray-400">Format: JPG, PNG (Maks 2MB). Kosongkan jika tidak ingin mengubah gambar.</p>
                        </div>
                    </div>
                </div>

                {{-- Judul --}}
                <div class="col-span-1">
                    <label for="judul" class="block text-sm font-semibold text-brand-dark mb-1">Judul Buku <span class="text-red-500">*</span></label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul ?? '') }}" required
                           class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40">
                </div>

                {{-- Pengarang --}}
                <div class="col-span-1">
                    <label for="pengarang" class="block text-sm font-semibold text-brand-dark mb-1">Pengarang <span class="text-red-500">*</span></label>
                    <input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang', $buku->pengarang ?? '') }}" required
                           class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40">
                </div>

                {{-- Penerbit --}}
                <div class="col-span-1 md:col-span-2">
                    <label for="penerbit" class="block text-sm font-semibold text-brand-dark mb-1">Penerbit <span class="text-red-500">*</span></label>
                    <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit ?? '') }}" required
                           class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40">
                </div>

                {{-- Tahun --}}
                <div class="col-span-1">
                    <label for="tahun" class="block text-sm font-semibold text-brand-dark mb-1">Tahun Terbit <span class="text-red-500">*</span></label>
                    <input type="number" id="tahun" name="tahun" value="{{ old('tahun', $buku->tahun ?? '') }}" min="1900" max="{{ date('Y') }}" required
                           class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40">
                </div>

                {{-- Stok --}}
                <div class="col-span-1">
                    <label for="stok" class="block text-sm font-semibold text-brand-dark mb-1">Stok <span class="text-red-500">*</span></label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', $buku->stok ?? '') }}" min="0" required
                           class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40">
                </div>

                {{-- Deskripsi --}}
                <div class="col-span-1 md:col-span-2">
                    <label for="deskripsi" class="block text-sm font-semibold text-brand-dark mb-1">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Masukkan deskripsi buku..."
                              class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/40 resize-none">{{ old('deskripsi', $buku->deskripsi ?? '') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-brand-bg">
                <a href="{{ url('/buku') }}" class="px-5 py-2.5 border border-brand-bg rounded-lg shadow-sm text-sm font-semibold text-brand-dark bg-brand-neutral hover:bg-brand-bg transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-brand hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand transition flex items-center">
                    <i class="fas fa-save mr-2"></i> {{ $buku ? 'Update Buku' : 'Simpan Buku' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('gambar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('previewGambar');
            const placeholder = document.getElementById('previewPlaceholder');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
