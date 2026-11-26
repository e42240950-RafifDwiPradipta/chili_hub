@extends('layouts.petani')
@section('title', 'Dijual ke Mana - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Cabai Anda Dijual ke Mana</h1>
<p class="text-cokelat-sedang">Transparansi penyaluran setiap setoran cabai Anda ke pedagang pasar maupun grosir.</p>

@forelse($setorans as $s)
    <div class="glass-card rounded-2xl p-5 space-y-3">
        <div class="flex justify-between items-center border-b border-krem-garis pb-3">
            <div>
                <p class="font-bold">Setoran {{ $s->tanggal->translatedFormat('d M Y') }}</p>
                <span class="text-xs text-cokelat-sedang">Resi: {{ $s->kode_resi }} &bull; Total {{ number_format($s->berat_kg, 1) }} kg</span>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-full bg-krem-gelap font-semibold">
                Susut sortasi: {{ $s->susut_sortasi_persen }}%
            </span>
        </div>

        @if($s->alokasis->count())
            <div class="space-y-2">
                @foreach($s->alokasis as $alokasi)
                    <div class="p-3 bg-krem rounded-xl flex justify-between items-center">
                        <div>
                            <p class="font-bold text-cokelat-tua">{{ $alokasi->penjualan->pembeli->nama }}</p>
                            <p class="text-xs text-cokelat-sedang">
                                Terjual {{ $alokasi->penjualan->tanggal->translatedFormat('d M Y') }} &bull;
                                Harga jual: Rp{{ number_format($alokasi->penjualan->harga_jual_per_kg, 0, ',', '.') }}/kg
                            </p>
                        </div>
                        <span class="font-bold text-daun">{{ number_format($alokasi->berat_dialokasikan_kg, 1) }} kg</span>
                    </div>
                @endforeach
            </div>
        @endif

        @if($s->sisa_berat_fifo > 0)
            <p class="text-sm text-cokelat-sedang italic">
                Sisa stok <strong>{{ number_format($s->sisa_berat_fifo, 1) }} kg</strong> sedang dalam proses pengiriman/penjualan ke pembeli.
            </p>
        @endif
    </div>
@empty
    <div class="glass-card rounded-2xl p-6 text-center text-cokelat-sedang">
        Belum ada riwayat setoran untuk dilacak.
    </div>
@endforelse
@endsection