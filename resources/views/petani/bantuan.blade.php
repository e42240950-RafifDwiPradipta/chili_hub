@extends('layouts.petani')
@section('title', 'Bantuan - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Bantuan & Kontak</h1>

<div class="glass-card rounded-2xl p-5 space-y-4">
    <p class="text-cokelat-sedang">
        Jika ada kendala terkait jadwal timbang, selisih catatan resi, atau lupa PIN, silakan hubungi Admin ChiliHub atau Ketua Poktan Anda.
    </p>

    <a href="https://wa.me/{{ $waAdmin }}?text={{ urlencode('Halo Admin ChiliHub, saya ' . $petani->nama . ' (' . ($petani->poktan->nama ?? '') . ') butuh bantuan terkait...') }}"
       target="_blank"
       class="w-full min-h-12 inline-flex items-center justify-center rounded-xl bg-daun text-white font-bold">
        Hubungi Admin via WhatsApp
    </a>

    <a href="{{ route('petani.hitung') }}"
       class="w-full min-h-12 inline-flex items-center justify-center rounded-xl border border-krem-garis font-bold hover:bg-krem-gelap">
        Lihat Penjelasan Rumus Harga
    </a>
</div>
@endsection