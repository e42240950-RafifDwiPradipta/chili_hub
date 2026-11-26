@extends('layouts.admin')
@section('title', 'Dasbor Pilot - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Dasbor Pemantauan Tahap Pilot</h1>

<!-- Peringatan Aktif -->
@if(!$hargaHariIni || $piutangTerlambat->count() || $setoranSusutTinggi->count())
    <div class="bg-cabai-muda border border-cabai/30 rounded-2xl p-5 space-y-2">
        <h2 class="font-bold text-cabai-tua">Perhatian Hari Ini:</h2>
        <ul class="list-disc list-inside text-sm text-cabai-tua space-y-1">
            @if(!$hargaHariIni)
                <li>Harga jual pasar hari ini belum diisi. <a href="{{ route('admin.harga') }}" class="underline font-bold">Isi sekarang &rarr;</a></li>
            @endif
            @foreach($piutangTerlambat as $pt)
                <li>Piutang terlambat: <strong>{{ $pt->pembeli->nama }}</strong> ({{ $pt->kode_invoice }} - Rp{{ number_format($pt->total_tagihan, 0, ',', '.') }}).</li>
            @endforeach
            @foreach($setoranSusutTinggi as $st)
                <li>Susut di atas {{ $batasSusut }}%: Setoran <strong>{{ $st->petani->nama }}</strong> ({{ $st->susut_sortasi_persen }}%).</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- 4 Indikator Keberhasilan Pilot (Bagian 12 Dokumen) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="glass-card rounded-2xl p-5">
        <span class="text-sm text-cokelat-sedang block">Volume Dibeli / Kuota</span>
        <strong class="text-2xl text-cabai">{{ number_format($totalDibeliKg, 0) }} <span class="text-sm font-normal text-cokelat-sedang">/ {{ number_format($kuotaPilot, 0) }} kg</span></strong>
        <div class="w-full h-2 bg-krem-gelap rounded-full mt-2 overflow-hidden">
            <div class="h-full bg-cabai" style="width: {{ min(100, round(($totalDibeliKg/max(1,$kuotaPilot))*100)) }}%"></div>
        </div>
    </div>

    <div class="glass-card rounded-2xl p-5">
        <span class="text-sm text-cokelat-sedang block">Rata-rata Susut (Target &le; {{ $batasSusut }}%)</span>
        <strong class="text-2xl {{ $rataSusut <= $batasSusut ? 'text-daun' : 'text-cabai-tua' }}">{{ number_format($rataSusut, 2) }}%</strong>
        <span class="text-xs text-cokelat-sedang block mt-1">Total terjual: {{ number_format($totalTerjualKg, 0) }} kg</span>
    </div>

    <div class="glass-card rounded-2xl p-5">
        <span class="text-sm text-cokelat-sedang block">Terjual ke Pembeli Tetap</span>
        <strong class="text-2xl {{ $persenPembeliTetap >= 70 ? 'text-daun' : 'text-cokelat-tua' }}">{{ $persenPembeliTetap }}%</strong>
        <span class="text-xs text-cokelat-sedang block mt-1">Syarat naik kuota 6 ton: &ge; 70%</span>
    </div>

    <div class="glass-card rounded-2xl p-5">
        <span class="text-sm text-cokelat-sedang block">Margin Kotor Aktual</span>
        <strong class="text-2xl text-cokelat-tua">{{ $persenMargin }}%</strong>
        <span class="text-xs text-cokelat-sedang block mt-1">Target acuan pilot: ~2%</span>
    </div>
</div>
@endsection