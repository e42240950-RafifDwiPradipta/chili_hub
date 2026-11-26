@extends('layouts.petani')
@section('title', 'Kuota & Jadwal - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Kuota Musim Ini & Jadwal Setor</h1>

<div class="glass-card rounded-2xl p-5 space-y-4">
    <div class="grid grid-cols-3 gap-2 text-center">
        <div class="p-3 bg-krem rounded-xl">
            <span class="text-xs text-cokelat-sedang block">Batas Kuota</span>
            <strong class="text-lg">{{ number_format($petani->kuota_maksimal, 0) }} kg</strong>
        </div>
        <div class="p-3 bg-krem rounded-xl">
            <span class="text-xs text-cokelat-sedang block">Sudah Disetor</span>
            <strong class="text-lg text-cabai">{{ number_format($petani->kuota_terpakai, 0) }} kg</strong>
        </div>
        <div class="p-3 bg-daun-muda/60 rounded-xl">
            <span class="text-xs text-cokelat-sedang block">Sisa Kuota</span>
            <strong class="text-lg text-daun">{{ number_format($petani->sisa_kuota, 0) }} kg</strong>
        </div>
    </div>
    <p class="text-sm text-cokelat-sedang">
        Kuota otomatis berkurang setiap kali setoran Anda ditimbang dan dicatat di titik kumpul Poktan.
    </p>
</div>

<div class="glass-card rounded-2xl p-5 space-y-3">
    <h2 class="font-bold text-lg text-cabai">Informasi Titik Kumpul</h2>
    <div>
        <span class="text-sm text-cokelat-sedang block">Kelompok Tani (Poktan)</span>
        <strong>{{ $petani->poktan->nama ?? '-' }} (Ketua: {{ $petani->poktan->ketua ?? '-' }})</strong>
    </div>
    <div>
        <span class="text-sm text-cokelat-sedang block">Jadwal Setoran Rutin</span>
        <strong>{{ $petani->poktan->jadwal_setoran ?? 'Akan diinfokan Ketua Poktan' }}</strong>
    </div>
    <div>
        <span class="text-sm text-cokelat-sedang block">Lokasi Timbang</span>
        <strong>{{ $petani->poktan->lokasi_titik_kumpul ?? '-' }}</strong>
    </div>
</div>
@endsection