@extends('layouts.petani')
@section('title', 'Beranda Petani - ChiliHub')

@section('content')
<!-- Kartu Harga Beli Hari Ini (Angka 40px) -->
<div class="glass-card-cabai rounded-2xl p-5">
    <p class="text-sm font-semibold text-cokelat-sedang">Harga Beli ke Petani Hari Ini</p>
    <p class="text-[40px] leading-tight font-bold text-cabai my-1">
        Rp{{ number_format($hargaHariIni->harga_beli ?? 0, 0, ',', '.') }}<span class="text-base font-normal text-cokelat-sedang">/kg</span>
    </p>
    <div class="grid grid-cols-2 gap-2 pt-3 mt-3 border-t border-krem-garis text-sm">
        <div>
            <span class="text-cokelat-sedang block">Harga Jual Pasar</span>
            <strong>Rp{{ number_format($hargaHariIni->harga_jual ?? 0, 0, ',', '.') }}/kg</strong>
        </div>
        <div>
            <span class="text-cokelat-sedang block">Harga Dasar (Aman)</span>
            <strong class="text-daun">Rp{{ number_format($hargaDasar, 0, ',', '.') }}/kg</strong>
        </div>
    </div>
</div>

<!-- Ringkasan Kuota Musim Ini -->
@php
    $persenKuota = min(100, round(($petani->kuota_terpakai / max(1, $petani->kuota_maksimal)) * 100));
@endphp
<div class="glass-card rounded-2xl p-5 space-y-3">
    <div class="flex justify-between items-center">
        <h2 class="font-bold text-lg">Kuota Setoran Anda</h2>
        <a href="{{ route('petani.kuota') }}" class="text-cabai font-semibold text-sm underline">Lihat Jadwal</a>
    </div>
    <div class="w-full h-4 bg-krem-gelap rounded-full overflow-hidden">
        <div class="h-full bg-cabai rounded-full" style="width: {{ $persenKuota }}%"></div>
    </div>
    <div class="flex justify-between text-sm">
        <span>Terpakai: <strong>{{ number_format($petani->kuota_terpakai, 0) }} kg</strong></span>
        <span>Sisa Kuota: <strong class="text-daun">{{ number_format($petani->sisa_kuota, 0) }} kg</strong> (dari {{ number_format($petani->kuota_maksimal, 0) }} kg)</span>
    </div>
</div>

<!-- Jadwal Setoran Berikutnya -->
<div class="glass-chip rounded-2xl p-5 space-y-1">
    <p class="text-sm font-semibold text-cokelat-sedang">Jadwal & Titik Kumpul Poktan</p>
    <p class="font-bold text-cokelat-tua">{{ $petani->poktan->jadwal_setoran ?? 'Menunggu jadwal dari Ketua Poktan' }}</p>
    <p class="text-sm text-cokelat-sedang">{{ $petani->poktan->lokasi_titik_kumpul ?? '-' }}</p>
</div>

<!-- Grafik 7 Hari -->
<div class="glass-card rounded-2xl p-5">
    <div class="flex justify-between items-center mb-3">
        <h2 class="font-bold text-lg">Harga 7 Hari Terakhir</h2>
        <a href="{{ route('petani.hitung') }}" class="text-cabai font-semibold text-sm underline">Rumus Harga</a>
    </div>
    @php $maxH = $riwayat7->max('harga_beli') ?: 50000; @endphp
    <div class="grid grid-cols-7 gap-2 items-end h-32 pt-4 border-b border-krem-garis pb-2">
        @foreach($riwayat7 as $r)
            <div class="flex flex-col items-center justify-end h-full">
                <span class="text-[11px] font-bold text-cabai mb-1">{{ number_format($r->harga_beli/1000, 1) }}k</span>
                <div class="w-full max-w-8 bg-cabai rounded-t" style="height: {{ max(15, round(($r->harga_beli/$maxH)*100)) }}%"></div>
            </div>
        @endforeach
    </div>
    <div class="grid grid-cols-7 gap-2 pt-1 text-center text-xs text-cokelat-sedang">
        @foreach($riwayat7 as $r)
            <span>{{ $r->tanggal->format('d/m') }}</span>
        @endforeach
    </div>
</div>
@endsection