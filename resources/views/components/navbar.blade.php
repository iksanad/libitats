<nav x-data="{ open: false }" class="bg-brand-dark shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a class="flex items-center text-xl font-bold text-brand-highlight hover:text-white transition" href="{{ url('/') }}">
                    <i class="fas fa-book-open mr-2"></i> libitats - Perpustakaan Kampus
                </a>
            </div>

            <!-- Hamburger Button -->
            <div class="-mr-2 flex items-center md:hidden">
                <button @click="open = !open" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-brand-highlight hover:text-white hover:bg-brand focus:outline-none transition duration-150 ease-in-out" aria-label="Main menu">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex md:items-center md:space-x-1">
                <!-- <a class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->is('/') || request()->is('') ? 'text-white bg-brand font-semibold' : 'text-brand-highlight hover:text-white hover:bg-brand' }}" href="{{ url('/') }}">
                    <i class="fas fa-home mr-1"></i> Home
                </a> -->

                @if(session('user_id'))
                    @if(session('role') === 'admin')
                        <a class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->is('admin') ? 'text-white bg-brand font-semibold' : 'text-brand-highlight hover:text-white hover:bg-brand' }}" href="{{ url('/admin') }}">
                            <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                        </a>
                        <a class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->is('buku') || request()->is('buku/form*') ? 'text-white bg-brand font-semibold' : 'text-brand-highlight hover:text-white hover:bg-brand' }}" href="{{ url('/buku') }}">
                            <i class="fas fa-books mr-1"></i> Kelola Buku
                        </a>
                        <a class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->is('peminjaman*') ? 'text-white bg-brand font-semibold' : 'text-brand-highlight hover:text-white hover:bg-brand' }}" href="{{ url('/peminjaman') }}">
                            <i class="fas fa-hand-holding-heart mr-1"></i> Peminjaman
                        </a>
                    @else
                        <a class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->is('mahasiswa') ? 'text-white bg-brand font-semibold' : 'text-brand-highlight hover:text-white hover:bg-brand' }}" href="{{ url('/mahasiswa') }}">
                            <i class="fas fa-user mr-1"></i> Dashboard Saya
                        </a>
                        <a class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->is('buku/katalog') ? 'text-white bg-brand font-semibold' : 'text-brand-highlight hover:text-white hover:bg-brand' }}" href="{{ url('/buku/katalog') }}">
                            <i class="fas fa-book mr-1"></i> Katalog
                        </a>
                    @endif

                    <div class="hidden md:flex md:items-center md:ml-3 border-l border-brand pl-3 space-x-3">
                        <span class="text-brand-highlight text-sm font-medium flex items-center">
                            <i class="fas fa-user-circle mr-2 text-lg"></i> {{ session('nama') }}
                        </span>
                        <form action="{{ url('/auth/logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="border border-brand-highlight text-brand-highlight hover:bg-brand-highlight hover:text-brand-dark px-3 py-1.5 rounded-md text-sm font-medium transition flex items-center">
                                <i class="fas fa-sign-out-alt mr-1"></i> Logout
                            </button>
                        </form>
                    </div>
                @else
                    <div class="hidden md:flex md:items-center md:ml-3 border-l border-brand pl-3 space-x-2">
                        <a class="text-brand-highlight hover:text-white px-3 py-2 rounded-md text-sm font-medium transition {{ request()->is('auth') ? 'bg-brand text-white' : '' }}" href="{{ url('/auth') }}">
                            <i class="fas fa-sign-in-alt mr-1"></i> Login
                        </a>
                        <a class="bg-brand-accent text-white hover:bg-brand-highlight hover:text-brand-dark px-4 py-2 rounded-md text-sm font-medium transition shadow-sm" href="{{ url('/auth/register') }}">
                            <i class="fas fa-user-plus mr-1"></i> Daftar
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-cloak class="md:hidden bg-brand border-t border-brand absolute w-full left-0 z-40">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <a class="block px-3 py-2 rounded-md text-base font-medium {{ request()->is('/') || request()->is('') ? 'text-white bg-brand-dark' : 'text-brand-highlight hover:text-white hover:bg-brand-dark' }}" href="{{ url('/') }}">
                <i class="fas fa-home mr-2"></i> Home
            </a>
            <a class="block px-3 py-2 rounded-md text-base font-medium {{ request()->is('buku/katalog') ? 'text-white bg-brand-dark' : 'text-brand-highlight hover:text-white hover:bg-brand-dark' }}" href="{{ url('/buku/katalog') }}">
                <i class="fas fa-book mr-2"></i> Katalog
            </a>

            @if(session('user_id'))
                @if(session('role') === 'admin')
                    <a class="block px-3 py-2 rounded-md text-base font-medium {{ request()->is('admin') ? 'text-white bg-brand-dark' : 'text-brand-highlight hover:text-white hover:bg-brand-dark' }}" href="{{ url('/admin') }}">
                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                    </a>
                    <a class="block px-3 py-2 rounded-md text-base font-medium {{ request()->is('buku') || request()->is('buku/form*') ? 'text-white bg-brand-dark' : 'text-brand-highlight hover:text-white hover:bg-brand-dark' }}" href="{{ url('/buku') }}">
                        <i class="fas fa-books mr-2"></i> Kelola Buku
                    </a>
                    <a class="block px-3 py-2 rounded-md text-base font-medium {{ request()->is('peminjaman*') ? 'text-white bg-brand-dark' : 'text-brand-highlight hover:text-white hover:bg-brand-dark' }}" href="{{ url('/peminjaman') }}">
                        <i class="fas fa-hand-holding-heart mr-2"></i> Peminjaman
                    </a>
                @else
                    <a class="block px-3 py-2 rounded-md text-base font-medium {{ request()->is('mahasiswa') ? 'text-white bg-brand-dark' : 'text-brand-highlight hover:text-white hover:bg-brand-dark' }}" href="{{ url('/mahasiswa') }}">
                        <i class="fas fa-user mr-2"></i> Dashboard Saya
                    </a>
                @endif
            @endif
        </div>

        @if(session('user_id'))
            <div class="pt-4 pb-3 border-t border-brand-dark">
                <div class="flex items-center px-5">
                    <i class="fas fa-user-circle text-brand-highlight text-3xl"></i>
                    <div class="ml-3">
                        <div class="text-base font-medium text-white">{{ session('nama') }}</div>
                        <div class="text-sm font-medium text-brand-highlight capitalize">{{ session('role') }}</div>
                    </div>
                </div>
                <div class="mt-3 px-2 space-y-1">
                    <form action="{{ url('/auth/logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-brand-highlight hover:text-white hover:bg-brand-dark transition">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="pt-2 pb-4 border-t border-brand-dark px-4 flex flex-col space-y-2">
                <a class="block w-full text-center px-4 py-2 border border-brand-highlight shadow-sm text-base font-medium rounded-md text-brand-highlight hover:bg-brand-dark transition" href="{{ url('/auth') }}">
                    <i class="fas fa-sign-in-alt mr-1"></i> Login
                </a>
                <a class="block w-full text-center px-4 py-2 border border-transparent shadow-sm text-base font-medium rounded-md text-brand-dark bg-brand-accent hover:bg-brand-highlight transition" href="{{ url('/auth/register') }}">
                    <i class="fas fa-user-plus mr-1"></i> Daftar
                </a>
            </div>
        @endif
    </div>
</nav>