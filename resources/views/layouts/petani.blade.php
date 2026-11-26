<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Petani - ChiliHub')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-cokelat-tua pb-24 md:pb-8">

    <!-- Header Portal Petani -->
    <header class="glass-nav sticky top-0 z-30">
        <div class="max-w-3xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-bold text-cabai text-lg">ChiliHub</span>
                    <span class="text-xs px-2 py-0.5 rounded-full glass-chip text-cokelat-sedang font-semibold">
                        {{ $petani->poktan->nama ?? 'Mitra Poktan' }}
                    </span>
                </div>
                <p class="font-bold text-cokelat-tua text-base">Halo, {{ $petani->nama }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="min-h-12 px-4 rounded-xl glass-input text-cabai font-semibold hover:bg-cabai-muda cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>

        <!-- Navigasi Desktop (Tersembunyi di HP) -->
        <nav class="hidden md:flex max-w-3xl mx-auto px-4 border-t border-white/60 gap-1 overflow-x-auto">
            <a href="{{ route('petani.beranda') }}" class="py-3 px-4 font-semibold border-b-2 {{ request()->routeIs('petani.beranda') ? 'border-cabai text-cabai' : 'border-transparent text-cokelat-sedang' }}">Beranda</a>
            <a href="{{ route('petani.resi') }}" class="py-3 px-4 font-semibold border-b-2 {{ request()->routeIs('petani.resi') ? 'border-cabai text-cabai' : 'border-transparent text-cokelat-sedang' }}">Resi</a>
            <a href="{{ route('petani.kuota') }}" class="py-3 px-4 font-semibold border-b-2 {{ request()->routeIs('petani.kuota') ? 'border-cabai text-cabai' : 'border-transparent text-cokelat-sedang' }}">Kuota & Jadwal</a>
            <a href="{{ route('petani.dijual') }}" class="py-3 px-4 font-semibold border-b-2 {{ request()->routeIs('petani.dijual') ? 'border-cabai text-cabai' : 'border-transparent text-cokelat-sedang' }}">Dijual ke Mana</a>
            <a href="{{ route('petani.hitung') }}" class="py-3 px-4 font-semibold border-b-2 {{ request()->routeIs('petani.hitung') ? 'border-cabai text-cabai' : 'border-transparent text-cokelat-sedang' }}">Cara Hitung</a>
            <a href="{{ route('petani.bantuan') }}" class="py-3 px-4 font-semibold border-b-2 {{ request()->routeIs('petani.bantuan') ? 'border-cabai text-cabai' : 'border-transparent text-cokelat-sedang' }}">Bantuan</a>
        </nav>
    </header>

    <!-- Konten Utama (1 Kolom Kartu Bersusun) -->
    <main class="max-w-3xl mx-auto px-4 py-6 space-y-5">
        @yield('content')
    </main>

    <!-- Floating Glass Bottom Navigation Bar Khusus HP -->
    <nav class="md:hidden fixed bottom-3 inset-x-3 glass-nav rounded-2xl border border-white/80 z-40 grid grid-cols-5 text-center text-xs font-semibold overflow-hidden">
        <a href="{{ route('petani.beranda') }}" class="py-3 flex flex-col items-center justify-center {{ request()->routeIs('petani.beranda') ? 'text-cabai bg-white/70 font-bold' : 'text-cokelat-sedang' }}">
            <span>Beranda</span>
        </a>
        <a href="{{ route('petani.resi') }}" class="py-3 flex flex-col items-center justify-center {{ request()->routeIs('petani.resi') ? 'text-cabai bg-white/70 font-bold' : 'text-cokelat-sedang' }}">
            <span>Resi</span>
        </a>
        <a href="{{ route('petani.kuota') }}" class="py-3 flex flex-col items-center justify-center {{ request()->routeIs('petani.kuota') ? 'text-cabai bg-white/70 font-bold' : 'text-cokelat-sedang' }}">
            <span>Kuota</span>
        </a>
        <a href="{{ route('petani.dijual') }}" class="py-3 flex flex-col items-center justify-center {{ request()->routeIs('petani.dijual') ? 'text-cabai bg-white/70 font-bold' : 'text-cokelat-sedang' }}">
            <span>Dijual</span>
        </a>
        <a href="{{ route('petani.bantuan') }}" class="py-3 flex flex-col items-center justify-center {{ request()->routeIs('petani.bantuan') || request()->routeIs('petani.hitung') ? 'text-cabai bg-white/70 font-bold' : 'text-cokelat-sedang' }}">
            <span>Info</span>
        </a>
    </nav>

</body>
</html>