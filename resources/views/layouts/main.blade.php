<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Perpustakaan Kampus')</title>

    {{-- Tailwind + Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Simple DataTables CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    {{-- Poppins font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* DataTables override to blend with brand */
        .dataTable-wrapper .dataTable-top,
        .dataTable-wrapper .dataTable-bottom {
            padding: 0.75rem 0;
        }
        .dataTable-wrapper .dataTable-input {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            outline: none;
        }
        .dataTable-wrapper .dataTable-input:focus {
            border-color: #84240c;
            box-shadow: 0 0 0 2px rgba(132,36,12,0.2);
        }
        .dataTable-wrapper .dataTable-selector {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .dataTable-wrapper .dataTable-pagination li a {
            border-radius: 0.375rem;
            padding: 0.25rem 0.6rem;
            font-size: 0.8rem;
            color: #84240c;
        }
        .dataTable-wrapper .dataTable-pagination li.active a {
            background-color: #84240c;
            color: #fff;
        }
        .dataTable-wrapper .dataTable-pagination li a:hover {
            background-color: #fec18b;
            color: #563232;
        }
        [x-cloak] { display: none !important; }
    </style>

    @stack('styles')
</head>
<body class="bg-brand-bg text-brand-dark font-sans antialiased min-h-screen flex flex-col">

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Flash Messages --}}
    @if(session('flash_message'))
        <div class="container mx-auto px-4 mt-6">
            @php
                $type = session('flash_type', 'info');
                $bgClass = 'bg-brand-highlight/40 text-brand-dark border-brand-highlight';
                $iconClass = 'fa-info-circle text-brand-accent';
                if ($type === 'success') {
                    $bgClass = 'bg-green-100 text-green-800 border-green-300';
                    $iconClass = 'fa-check-circle text-green-500';
                } elseif ($type === 'danger') {
                    $bgClass = 'bg-red-100 text-red-800 border-red-300';
                    $iconClass = 'fa-exclamation-triangle text-red-500';
                } elseif ($type === 'warning') {
                    $bgClass = 'bg-yellow-100 text-yellow-800 border-yellow-300';
                    $iconClass = 'fa-exclamation-circle text-yellow-600';
                }
            @endphp
            <div class="flex items-center p-4 mb-4 border rounded-lg shadow-sm {{ $bgClass }} relative" role="alert" id="flashAlert">
                <i class="fas {{ $iconClass }} text-xl mr-3"></i>
                <div class="flex-1">{{ session('flash_message') }}</div>
                <button type="button" class="text-current opacity-60 hover:opacity-100 font-bold px-2 py-1 ml-2" onclick="document.getElementById('flashAlert').remove()" aria-label="Close">&times;</button>
            </div>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="container mx-auto px-4 mt-6">
            <div class="flex items-start p-4 mb-4 bg-red-100 text-red-800 border border-red-300 rounded-lg shadow-sm relative" role="alert" id="errorAlert">
                <i class="fas fa-exclamation-triangle text-xl text-red-500 mr-3 mt-1"></i>
                <div class="flex-1">
                    <strong class="block mb-1">Terdapat kesalahan:</strong>
                    <ul class="list-disc pl-5 m-0 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="text-red-500 hover:text-red-700 font-bold px-2 py-1 ml-2" onclick="document.getElementById('errorAlert').remove()" aria-label="Close">&times;</button>
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main class="container mx-auto px-4 mt-6 mb-12 flex-grow">
        @yield('content')
    </main>

    @include('components.footer')
    @include('components.script')
    @stack('scripts')

</body>
</html>