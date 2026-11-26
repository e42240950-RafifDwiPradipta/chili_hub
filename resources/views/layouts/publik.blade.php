<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ChiliHub - Harga Adil Cabai Rawit C-41 Bondowoso')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen flex flex-col text-cokelat-tua" x-data="{ menuBuka: false }">

    <!-- Navbar Publik -->
    <header class="glass-nav sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('beranda') }}" class="flex items-center gap-2 font-bold text-xl text-cabai">
                <span class="inline-block w-3 h-3 rounded-full bg-cabai"></span>
                ChiliHub
            </a>

            <!-- Menu Desktop -->
            <nav class="hidden md:flex items-center gap-6 text-base font-medium text-cokelat-sedang">
                <a href="{{ route('harga') }}" class="hover:text-cabai {{ request()->routeIs('harga') ? 'text-cabai font-semibold' : '' }}">Harga Hari Ini</a>
                <a href="{{ route('cara-kerja') }}" class="hover:text-cabai {{ request()->routeIs('cara-kerja') ? 'text-cabai font-semibold' : '' }}">Cara Kerja</a>
                <a href="{{ route('untuk-petani') }}" class="hover:text-cabai {{ request()->routeIs('untuk-petani') ? 'text-cabai font-semibold' : '' }}">Untuk Petani</a>
                <a href="{{ route('untuk-pembeli') }}" class="hover:text-cabai {{ request()->routeIs('untuk-pembeli') ? 'text-cabai font-semibold' : '' }}">Untuk Pembeli</a>
                <a href="{{ route('tentang') }}" class="hover:text-cabai {{ request()->routeIs('tentang') ? 'text-cabai font-semibold' : '' }}">Tentang</a>
                <a href="{{ route('faq') }}" class="hover:text-cabai {{ request()->routeIs('faq') ? 'text-cabai font-semibold' : '' }}">FAQ</a>
            </nav>

            <!-- Tombol Masuk + Hamburger HP -->
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-12 px-5 rounded-xl bg-cabai text-white font-semibold hover:bg-cabai-tua transition">
                    Masuk
                </a>
                <button @click="menuBuka = !menuBuka" class="md:hidden min-h-12 min-w-12 flex items-center justify-center rounded-xl glass-input text-cokelat-tua" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menu Dropdown HP -->
        <div x-show="menuBuka" x-cloak class="md:hidden bg-white/90 backdrop-blur-md border-t border-white/60 px-4 py-3 space-y-1">
            <a href="{{ route('harga') }}" class="block py-3 px-3 rounded-lg hover:bg-krem/70 font-medium">Harga Hari Ini</a>
            <a href="{{ route('cara-kerja') }}" class="block py-3 px-3 rounded-lg hover:bg-krem/70 font-medium">Cara Kerja</a>
            <a href="{{ route('untuk-petani') }}" class="block py-3 px-3 rounded-lg hover:bg-krem/70 font-medium">Untuk Petani</a>
            <a href="{{ route('untuk-pembeli') }}" class="block py-3 px-3 rounded-lg hover:bg-krem/70 font-medium">Untuk Pembeli</a>
            <a href="{{ route('tentang') }}" class="block py-3 px-3 rounded-lg hover:bg-krem/70 font-medium">Tentang Kami</a>
            <a href="{{ route('faq') }}" class="block py-3 px-3 rounded-lg hover:bg-krem/70 font-medium">FAQ & Kontak</a>
        </div>

        <!-- Bar Tipis Harga Beli Hari Ini -->
        <div class="bg-cabai-muda/50 backdrop-blur-md border-t border-white/60 py-2 px-4 text-sm md:text-base">
            <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
                @if(isset($hargaHariIni) && $hargaHariIni)
                    <span>
                        Harga beli hari ini: <strong class="text-cabai font-bold">Rp{{ number_format($hargaHariIni->harga_beli, 0, ',', '.') }}/kg</strong>
                        <span class="text-cokelat-sedang text-sm">(diperbarui {{ $hargaHariIni->updated_at->format('H.i') }} WIB)</span>
                    </span>
                @else
                    <span class="text-cabai-tua font-semibold">Harga beli hari ini belum diperbarui admin.</span>
                @endif
                <a href="{{ route('harga') }}" class="text-cabai font-semibold underline text-sm">Lihat rincian &rarr;</a>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="glass-card border-t border-white/70 mt-12">
        <div class="max-w-6xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <div class="font-bold text-xl text-cabai mb-2">ChiliHub</div>
                <p class="text-cokelat-sedang text-base leading-relaxed">
                    Kemitraan pemasaran cabai rawit C-41 langsung dari petani Bondowoso ke pedagang pasar dan grosir dengan harga transparan.
                </p>
                <p class="text-xs text-cokelat-sedang mt-4 glass-chip p-3 rounded-lg">
                    Catatan: Harga yang tampil adalah harga acuan hari ini dan dapat berubah mengikuti pasar.
                </p>
            </div>

            <div>
                <h3 class="font-bold text-cokelat-tua mb-3">Tautan Cepat</h3>
                <ul class="space-y-2 text-cokelat-sedang">
                    <li><a href="{{ route('harga') }}" class="hover:text-cabai">Harga Hari Ini</a></li>
                    <li><a href="{{ route('cara-kerja') }}" class="hover:text-cabai">Cara Kerja & Rumus Harga</a></li>
                    <li><a href="{{ route('untuk-petani') }}" class="hover:text-cabai">Untuk Petani</a></li>
                    <li><a href="{{ route('untuk-pembeli') }}" class="hover:text-cabai">Untuk Pembeli</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-cabai">FAQ & Kontak</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold text-cokelat-tua mb-3">Kontak & Titik Kumpul</h3>
                <p class="text-cokelat-sedang mb-2">WhatsApp Resmi: <strong class="text-cokelat-tua">+{{ $waAdmin ?? '6281234567890' }}</strong></p>
                <p class="text-cokelat-sedang mb-3">Email: halo@chilihub.id</p>
                @if(isset($poktans) && $poktans->count())
                    <p class="text-sm font-semibold text-cokelat-tua">Poktan Mitra:</p>
                    <ul class="text-sm text-cokelat-sedang list-disc list-inside">
                        @foreach($poktans as $p)
                            <li>{{ $p->nama }} ({{ $p->desa }})</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        <div class="border-t border-white/60 py-4 text-center text-sm text-cokelat-sedang">
            &copy; {{ date('Y') }} ChiliHub Bondowoso. Tahap Pilot Kemitraan Cabai Rawit C-41.
        </div>
    </footer>

</body>
</html>