@extends('layouts.petani')
@section('title', 'Cara Hitung Harga - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Cara Hitung Harga Beli</h1>

<div class="glass-card rounded-2xl p-5 space-y-4">
    <p class="leading-relaxed">
        Harga yang Anda terima dihitung secara adil dari <strong>harga jual ke pasar/grosir</strong> dikurangi biaya susut perjalanan (5%), margin operasional ChiliHub (2%), dan biaya tetap angkut/tenaga.
    </p>

    <div class="p-4 bg-krem-gelap rounded-xl space-y-2">
        <p class="font-bold">Rumus Berlaku Saat Ini:</p>
        <p class="text-cabai font-bold">(Harga Jual Pasar &times; {{ $faktor }}) &minus; Rp{{ number_format($biayaTetap, 0, ',', '.') }}</p>
        <p class="text-sm text-cokelat-sedang">Dengan jaminan harga terendah (Harga Dasar): <strong class="text-daun">Rp{{ number_format($hargaDasar, 0, ',', '.') }}/kg</strong></p>
    </div>

    @if($hargaHariIni)
        <div class="p-4 border border-krem-garis rounded-xl space-y-1">
            <p class="font-bold">Simulasi Harga Hari Ini:</p>
            <p class="text-sm text-cokelat-sedang">1. Harga jual pasar hari ini: <strong>Rp{{ number_format($hargaHariIni->harga_jual, 0, ',', '.') }}/kg</strong></p>
            <p class="text-sm text-cokelat-sedang">2. Dikali faktor {{ $faktor }}: <strong>Rp{{ number_format($hargaHariIni->harga_jual * $faktor, 0, ',', '.') }}</strong></p>
            <p class="text-sm text-cokelat-sedang">3. Dikurangi biaya tetap Rp{{ number_format($biayaTetap, 0, ',', '.') }}: <strong class="text-cabai text-base">Rp{{ number_format($hargaHariIni->harga_beli, 0, ',', '.') }}/kg</strong></p>
        </div>
    @endif
</div>
@endsection