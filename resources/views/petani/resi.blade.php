@extends('layouts.petani')
@section('title', 'Resi Setoran - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Resi Setoran Digital</h1>

@forelse($setorans as $s)
    @php
        $statusLabel = match($s->status_bayar) {
            'sudah_dibayar' => ['Sudah dibayar', 'bg-daun-muda text-daun'],
            'diproses' => ['Sedang diproses', 'bg-krem-gelap text-cokelat-tua'],
            default => ['Belum dibayar', 'bg-cabai-muda text-cabai-tua'],
        };

        $teksWa = "RESI DIGITAL CHILIHUB\n"
            . "No. Resi: {$s->kode_resi}\n"
            . "Nama: {$petani->nama}\n"
            . "Tanggal: {$s->tanggal->format('d/m/Y')}\n"
            . "Berat Bersih: {$s->berat_kg} kg\n"
            . "Harga Beli: Rp" . number_format($s->harga_beli_per_kg, 0, ',', '.') . "/kg\n"
            . "Total Bayar: Rp" . number_format($s->total_bayar, 0, ',', '.') . "\n"
            . "Status: {$statusLabel[0]}";
    @endphp

    <div class="glass-card rounded-2xl p-5 space-y-3">
        <div class="flex justify-between items-start gap-2">
            <div>
                <span class="text-xs font-mono text-cokelat-sedang">{{ $s->kode_resi }}</span>
                <p class="font-bold text-lg">{{ $s->tanggal->translatedFormat('d M Y') }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $statusLabel[1] }}">
                {{ $statusLabel[0] }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-3 py-3 border-y border-krem-garis text-sm">
            <div>
                <span class="text-cokelat-sedang block">Berat Diterima</span>
                <strong class="text-base">{{ number_format($s->berat_kg, 1) }} kg</strong>
            </div>
            <div>
                <span class="text-cokelat-sedang block">Harga Beli</span>
                <strong class="text-base">Rp{{ number_format($s->harga_beli_per_kg, 0, ',', '.') }}/kg</strong>
            </div>
        </div>

        <div class="flex justify-between items-center">
            <span class="text-cokelat-sedang font-semibold">Total Diterima</span>
            <span class="text-xl font-bold text-cabai">Rp{{ number_format($s->total_bayar, 0, ',', '.') }}</span>
        </div>

        @if($s->catatan)
            <p class="text-sm text-cokelat-sedang bg-krem p-3 rounded-xl">Catatan: {{ $s->catatan }}</p>
        @endif

        <a href="https://wa.me/?text={{ urlencode($teksWa) }}" target="_blank"
           class="w-full min-h-12 inline-flex items-center justify-center rounded-xl border border-daun text-daun font-bold hover:bg-daun-muda/40">
            Kirim / Simpan Resi ke WhatsApp
        </a>
    </div>
@empty
    <div class="glass-card rounded-2xl p-6 text-center text-cokelat-sedang">
        Belum ada catatan setoran cabai.
    </div>
@endforelse
@endsection