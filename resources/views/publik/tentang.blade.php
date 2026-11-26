@extends('layouts.publik')
@section('title', 'Tentang Kami - ChiliHub')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl md:text-3xl font-bold">Tentang ChiliHub Bondowoso</h1>

    <div class="glass-card rounded-2xl p-6 space-y-4">
        <h2 class="text-xl font-bold text-cabai">Latar Belakang Masalah</h2>
        <p class="text-cokelat-tua leading-relaxed">
            Petani cabai rawit C-41 di Bondowoso sering menghadapi rantai pasok yang panjang, ketidakjelasan pembentukan harga di tingkat tengkulak, serta risiko harga jatuh drastis saat panen raya tiba.
        </p>
        <p class="text-cokelat-tua leading-relaxed">
            <strong>ChiliHub</strong> hadir sebagai agregator agribisnis berbasis kemitraan Poktan yang menjamin keterbukaan harga, menyediakan batas harga dasar, mencatat resi secara digital, dan mengolah kelebihan panen raya menjadi produk cabai bubuk bernilai tambah.
        </p>
    </div>

    <div class="glass-card rounded-2xl p-6">
        <h2 class="text-xl font-bold text-cabai mb-3">Poktan Mitra Tahap Pilot</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($poktans as $p)
                <div class="p-4 rounded-xl bg-krem border border-krem-garis">
                    <h3 class="font-bold text-lg">{{ $p->nama }}</h3>
                    <p class="text-sm text-cokelat-sedang">Desa {{ $p->desa }}, Kec. {{ $p->kecamatan }}</p>
                    <p class="text-sm text-cokelat-sedang mt-1">Ketua: <strong>{{ $p->ketua }}</strong></p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection