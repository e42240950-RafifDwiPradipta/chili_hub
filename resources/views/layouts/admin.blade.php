<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Kerja - ChiliHub')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen text-cokelat-tua" x-data="{ sidebarBuka: false }">

    @php
        $user = Auth::user();
        $hargaHariIniCek = \App\Models\HargaHarian::whereDate('tanggal', today())->first();
    @endphp

    <!-- Top Header -->
    <header class="glass-nav sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button @click="sidebarBuka = !sidebarBuka" class="lg:hidden min-h-12 min-w-12 flex items-center justify-center rounded-xl glass-input">
                    ☰
                </button>
                <a href="{{ $user->role === 'admin' ? route('admin.dasbor') : route('admin.setoran') }}" class="font-bold text-xl text-cabai">
                    ChiliHub <span class="text-xs px-2 py-0.5 rounded glass-chip text-cokelat-tua uppercase">{{ $user->role }}</span>
                </a>
                <span class="hidden md:inline text-sm text-cokelat-sedang">| {{ now()->translatedFormat('l, d M Y') }}</span>
            </div>

            <div class="flex items-center gap-3">
                @if(!$hargaHariIniCek)
                    <a href="{{ $user->role === 'admin' ? route('admin.harga') : '#' }}" class="px-3 py-1.5 rounded-lg bg-cabai-muda/80 backdrop-blur-xs text-cabai-tua text-xs md:text-sm font-bold">
                        Data harga hari ini belum diisi
                    </a>
                @endif
                <span class="hidden sm:inline font-semibold text-sm">Halo, {{ $user->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="min-h-12 px-4 rounded-xl glass-input text-cabai font-semibold hover:bg-cabai-muda cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 py-6 flex gap-6">
        <!-- Sidebar Navigasi Glass -->
        <aside :class="sidebarBuka ? 'block' : 'hidden lg:block'" class="w-64 shrink-0">
            <nav class="glass-card rounded-2xl p-3 space-y-1 sticky top-20">
                @if($user->role === 'admin')
                    <a href="{{ route('admin.dasbor') }}" class="block px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('admin.dasbor') ? 'bg-cabai text-white shadow-sm' : 'hover:bg-white/60' }}">Dasbor</a>
                    <a href="{{ route('admin.harga') }}" class="block px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('admin.harga') ? 'bg-cabai text-white shadow-sm' : 'hover:bg-white/60' }}">Harga Pasar</a>
                @endif

                <a href="{{ route('admin.setoran') }}" class="block px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('admin.setoran') ? 'bg-cabai text-white shadow-sm' : 'hover:bg-white/60' }}">Setoran & Resi</a>

                @if($user->role === 'admin')
                    <a href="{{ route('admin.penjualan') }}" class="block px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('admin.penjualan') ? 'bg-cabai text-white shadow-sm' : 'hover:bg-white/60' }}">Penjualan (FIFO)</a>
                    <a href="{{ route('admin.piutang') }}" class="block px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('admin.piutang') ? 'bg-cabai text-white shadow-sm' : 'hover:bg-white/60' }}">Piutang</a>
                    <hr class="border-white/60 my-2">
                    <a href="{{ route('admin.petani') }}" class="block px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('admin.petani') ? 'bg-cabai text-white shadow-sm' : 'hover:bg-white/60' }}">Petani & Poktan</a>
                    <a href="{{ route('admin.pembeli') }}" class="block px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('admin.pembeli') ? 'bg-cabai text-white shadow-sm' : 'hover:bg-white/60' }}">Pembeli</a>
                    <a href="{{ route('admin.laporan') }}" class="block px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('admin.laporan') ? 'bg-cabai text-white shadow-sm' : 'hover:bg-white/60' }}">Laporan</a>
                    <a href="{{ route('admin.pengaturan') }}" class="block px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('admin.pengaturan') ? 'bg-cabai text-white shadow-sm' : 'hover:bg-white/60' }}">Pengaturan</a>
                    <a href="{{ route('admin.log') }}" class="block px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('admin.log') ? 'bg-cabai text-white shadow-sm' : 'hover:bg-white/60' }}">Log Aktivitas</a>
                @endif
            </nav>
        </aside>

        <!-- Area Konten -->
        <main class="flex-1 min-w-0 space-y-6">
            @if(session('sukses'))
                <div class="p-4 rounded-xl bg-daun-muda/85 backdrop-blur-sm text-daun font-semibold border border-daun/20">
                    {{ session('sukses') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 rounded-xl bg-cabai-muda/85 backdrop-blur-sm text-cabai-tua font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>