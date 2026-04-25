<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Perpustakaan Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-brand-bg font-sans antialiased text-brand-dark min-h-screen flex items-center justify-center py-10 px-4">

    <div class="max-w-5xl w-full bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">

        <!-- Image Side -->
        <div class="md:w-5/12 h-64 md:h-auto bg-brand-dark relative hidden md:block">
            <img src="https://images.unsplash.com/photo-1731200301762-af6a21e9037a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx1bml2ZXJzaXR5JTIwbGlicmFyeSUyMGJvb2tzfGVufDF8fHx8MTc2MTYwOTkzOXww&ixlib=rb-4.1.0&q=80&w=1080"
                 alt="Library" class="absolute inset-0 w-full h-full object-cover" />
            <div class="absolute inset-0 bg-brand-dark/60"></div>
            <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-8">
                <i class="fas fa-book-open text-brand-highlight text-5xl mb-4"></i>
                <h1 class="text-white font-bold text-2xl mb-2">Perpustakaan Kampus</h1>
                <p class="text-brand-highlight/80 text-sm">Bergabung dan nikmati kemudahan peminjaman buku secara digital.</p>
            </div>
        </div>

        <!-- Form Side -->
        <div class="md:w-7/12 p-8 md:p-12">
            <div class="text-center md:text-left mb-6">
                <h2 class="text-3xl font-extrabold text-brand-dark">Buat Akun Baru</h2>
                <p class="text-sm text-gray-500 mt-2">Daftar untuk meminjam buku dan menikmati layanan perpustakaan</p>
            </div>

            <form action="{{ url('/auth/tambah') }}" method="post" class="space-y-4">
                @csrf

                @if(session('flash_message'))
                    @php
                        $type = session('flash_type');
                        $bgClass = $type == 'danger' ? 'bg-red-100 text-red-800 border-red-200' : ($type == 'success' ? 'bg-green-100 text-green-800 border-green-200' : 'bg-brand-highlight/30 text-brand-dark border-brand-highlight');
                    @endphp
                    <div class="p-4 border rounded-lg text-sm {{ $bgClass }}">
                        <i class="fas fa-info-circle mr-2"></i>{{ session('flash_message') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 bg-red-100 border border-red-200 rounded-lg text-sm text-red-800">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Nama Lengkap -->
                    <div class="col-span-1 md:col-span-2">
                        <label for="nama" class="block text-sm font-semibold text-brand-dark mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama') }}" placeholder="Masukkan Nama Lengkap" required
                               class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/50" />
                    </div>

                    <div>
                        <label for="npm" class="block text-sm font-semibold text-brand-dark mb-1">NPM <span class="text-red-500">*</span></label>
                        <input type="text" name="npm" id="npm" value="{{ old('npm') }}" placeholder="NN.NNNN.N.NNNNN" required
                               class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/50" />
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-semibold text-brand-dark mb-1">Username <span class="text-red-500">*</span></label>
                        <input type="text" name="username" id="username" value="{{ old('username') }}" placeholder="Masukkan Username" required
                               class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/50" />
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-brand-dark mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="user@kampus.ac.id" required
                               class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/50" />
                    </div>

                    <div>
                        <label for="telp" class="block text-sm font-semibold text-brand-dark mb-1">Nomor Telepon</label>
                        <input type="number" name="telp" id="telp" value="{{ old('telp') }}" placeholder="08XXXXXXXXXX"
                               class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/50" />
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-brand-dark mb-1">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" id="password" placeholder="Buat Password" required
                               class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/50" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-brand-dark mb-1">Ulangi Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi Password" required
                               class="w-full px-4 py-2.5 border border-brand-bg rounded-lg focus:ring-2 focus:ring-brand focus:border-brand outline-none transition bg-brand-neutral/50" />
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-brand hover:bg-brand-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand transition">
                        <i class="fas fa-user-plus mr-2"></i> Buat Akun
                    </button>
                </div>

                <p class="text-center text-sm text-gray-600 mt-2">
                    Sudah punya akun?
                    <a href="{{ url('/auth') }}" class="font-semibold text-brand-accent hover:text-brand transition">Masuk di sini.</a>
                </p>
            </form>
        </div>
    </div>

</body>
</html>
