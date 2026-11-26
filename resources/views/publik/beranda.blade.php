@extends('layouts.publik')
@section('title', 'ChiliHub - Harga Adil Cabai Rawit C-41 Bondowoso')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 space-y-10">
    <!-- Hero + Kartu Harga Utama -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-7 space-y-4">
            <span class="inline-block px-3 py-1 rounded-full bg-krem-gelap text-cokelat-sedang font-semibold text-sm">
                Kemitraan Petani Cabai Rawit C-41 • Bondowoso
            </span>
            <h1 class="text-3xl md:text-4xl font-bold text-cokelat-tua leading-tight">
                Jual Cabai Langsung dengan Harga Transparan & Resi Digital.
            </h1>
            <p class="text-cokelat-sedang text-lg">
                ChiliHub membeli cabai rawit C-41 langsung dari petani mitra dengan batas harga bawah yang aman, lalu menyalurkannya ke pasar dan grosir.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <a href="{{ route('harga') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-xl bg-cabai text-white font-bold hover:bg-cabai-tua">
                    Lihat Harga Hari Ini
                </a>
                <a href="{{ route('untuk-petani') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-xl glass-card text-cokelat-tua font-bold hover:bg-krem-gelap">
                    Gabung sebagai Petani
                </a>
            </div>
        </div>

        <!-- Kartu Harga Hari Ini (Angka 40px sesuai panduan) -->
        <div class="lg:col-span-5 glass-card-cabai rounded-2xl p-6 shadow-xs">
            <div class="flex items-center justify-between text-sm text-cokelat-sedang mb-2">
                <span class="font-semibold uppercase tracking-wide">Harga Beli ke Petani Hari Ini</span>
                <span class="px-2.5 py-1 rounded-full bg-daun-muda text-daun font-semibold">Aktif</span>
            </div>
            @if($hargaHariIni)
                <div class="text-[40px] leading-none font-bold text-cabai my-3">
                    Rp{{ number_format($hargaHariIni->harga_beli, 0, ',', '.') }}<span class="text-lg font-normal text-cokelat-sedang">/kg</span>
                </div>
                <div class="border-t border-krem-garis pt-3 mt-3 flex justify-between text-sm text-cokelat-sedang">
                    <span>Harga Dasar (Aman): <strong class="text-cokelat-tua">Rp{{ number_format($hargaDasar, 0, ',', '.') }}/kg</strong></span>
                    <span>Update: {{ $hargaHariIni->updated_at->format('H.i') }} WIB</span>
                </div>
            @else
                <div class="text-2xl font-bold text-cabai-tua my-4">Menunggu Pembaruan Hari Ini</div>
            @endif
        </div>
    </section>

    <!-- 3 Langkah Cara Kerja -->
    <section class="space-y-4">
        <h2 class="text-2xl font-bold">3 Langkah Cara Kerja</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="glass-card rounded-2xl p-5">
                <div class="w-10 h-10 rounded-xl bg-cabai text-white font-bold flex items-center justify-center mb-3">1</div>
                <h3 class="font-bold text-lg mb-1">Cek Harga Pagi Hari</h3>
                <p class="text-cokelat-sedang">Harga beli dihitung terbuka dari harga pasar dikurangi biaya operasional tetap.</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <div class="w-10 h-10 rounded-xl bg-cabai text-white font-bold flex items-center justify-center mb-3">2</div>
                <h3 class="font-bold text-lg mb-1">Setor di Titik Kumpul</h3>
                <p class="text-cokelat-sedang">Timbang cabai di gudang Poktan dan langsung terima resi digital via WhatsApp.</p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <div class="w-10 h-10 rounded-xl bg-cabai text-white font-bold flex items-center justify-center mb-3">3</div>
                <h3 class="font-bold text-lg mb-1">Pantau Penjualan</h3>
                <p class="text-cokelat-sedang">Petani bisa melihat ke pasar atau grosir mana cabainya terjual lewat portal HP.</p>
            </div>
        </div>
    </section>

    <!-- 3 Janji ChiliHub -->
    <section class="glass-chip rounded-2xl p-6 space-y-4">
        <h2 class="text-2xl font-bold">Tiga Janji ChiliHub</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-xl border border-krem-garis">
                <h3 class="font-bold text-cabai text-lg mb-1">1. Harga Jelas & Ada Batas Bawah</h3>
                <p class="text-cokelat-sedang">Saat harga pasar anjlok, petani tetap dilindungi harga dasar Rp{{ number_format($hargaDasar, 0, ',', '.') }}/kg.</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-krem-garis">
                <h3 class="font-bold text-cabai text-lg mb-1">2. Resi Digital Tanpa Ribet</h3>
                <p class="text-cokelat-sedang">Setiap kilogram setoran tercatat rapi lengkap dengan tanggal, harga, dan status bayar.</p>
            </div>
            <div class="bg-white p-5 rounded-xl border border-krem-garis">
                <h3 class="font-bold text-cabai text-lg mb-1">3. Tahu Cabai Dijual ke Mana</h3>
                <p class="text-cokelat-sedang">Sistem alokasi terbuka menunjukkan pembeli dan harga jual di tingkat grosir/pasar.</p>
            </div>
        </div>
    </section>

    <!-- Ajakan Pembeli -->
    <section class="glass-card rounded-2xl p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold">Pedagang Pasar atau Grosir Cabai?</h2>
            <p class="text-cokelat-sedang">Dapatkan pasokan cabai rawit C-41 segar terjadwal langsung dari petani mitra Bondowoso.</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <a href="{{ route('untuk-pembeli') }}" class="inline-flex items-center justify-center min-h-[48px] px-5 rounded-xl border border-krem-garis font-bold hover:bg-krem-gelap">
                Info Kemitraan Pembeli
            </a>
            <a href="https://wa.me/{{ $waAdmin }}?text={{ urlencode('Halo ChiliHub, saya ingin menanyakan pasokan cabai rawit C-41.') }}" target="_blank" class="inline-flex items-center justify-center min-h-[48px] px-5 rounded-xl bg-daun text-white font-bold">
                Hubungi WhatsApp
            </a>
        </div>
    </section>
</div>
@endsection