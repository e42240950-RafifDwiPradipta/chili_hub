@extends('layouts.publik')
@section('title', 'Cara Kerja & Rumus Harga - ChiliHub')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl md:text-3xl font-bold">Cara Kerja & Rumus Harga Transparan</h1>

    <div class="glass-card rounded-2xl p-6 space-y-4">
        <h2 class="text-xl font-bold text-cabai">Alur dari Kebun sampai Pembeli</h2>
        <ol class="list-decimal list-inside space-y-3 text-cokelat-tua">
            <li><strong>Penetapan Harga Pagi:</strong> Admin mengecek penawaran pedagang pasar/grosir lalu menerbitkan harga beli hari ini.</li>
            <li><strong>Sortasi & Timbang di Titik Kumpul:</strong> Cabai busuk dipisahkan di awal. Seluruh berat bersih yang diterima dibayar penuh.</li>
            <li><strong>Penerbitan Resi Digital:</strong> Petani mendapat resi lewat portal & WhatsApp, kuota 300 kg otomatis terpotong.</li>
            <li><strong>Penjualan & Alokasi FIFO:</strong> Cabai dikirim ke pembeli tetap. Sistem mencatat alokasi penjualan mulai dari setoran terlama.</li>
        </ol>
    </div>

    <div class="glass-card rounded-2xl p-6 space-y-4">
        <h2 class="text-xl font-bold text-cabai">Rumus Perhitungan Harga Beli</h2>
        <div class="p-4 bg-krem-gelap rounded-xl font-semibold text-cokelat-tua">
            Harga Beli = Nilai Tertinggi antara <span class="text-daun">Harga Dasar (Rp{{ number_format($hargaDasar, 0, ',', '.') }})</span> atau <span class="text-cabai">(Harga Jual &times; {{ $faktor }}) &minus; Rp{{ number_format($biayaTetap, 0, ',', '.') }}</span>
        </div>
        <p class="text-cokelat-sedang">
            Faktor <strong>{{ $faktor }}</strong> berasal dari 100% dikurangi cadangan susut perjalanan 5% dan margin operasional ChiliHub 2%. Biaya tetap <strong>Rp{{ number_format($biayaTetap, 0, ',', '.') }}/kg</strong> dipakai untuk angkut dan tenaga timbang.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
            <div class="p-4 border border-krem-garis rounded-xl">
                <h3 class="font-bold mb-1">Contoh 1: Harga Normal (Rp47.000/kg)</h3>
                <p class="text-sm text-cokelat-sedang">(Rp47.000 &times; 0,93) &minus; Rp1.250 = Rp43.710 &minus; Rp1.250</p>
                <p class="font-bold text-cabai mt-1">Petani Terima: Rp42.460/kg</p>
            </div>
            <div class="p-4 border border-krem-garis rounded-xl bg-daun-muda/40">
                <h3 class="font-bold mb-1">Contoh 2: Harga Pasar Anjlok (Rp10.000/kg)</h3>
                <p class="text-sm text-cokelat-sedang">Hasil hitung Rp8.050 (di bawah harga dasar)</p>
                <p class="font-bold text-daun mt-1">Petani Tetap Terima: Rp12.500/kg</p>
            </div>
        </div>
    </div>
</div>
@endsection