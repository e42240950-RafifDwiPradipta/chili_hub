@extends('layouts.admin')
@section('title', 'Penjualan & Alokasi FIFO - ChiliHub')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-2">
    <h1 class="text-2xl font-bold">Catat Penjualan (Alokasi FIFO Otomatis)</h1>
    <span class="px-4 py-2 rounded-xl bg-daun-muda text-daun font-bold text-sm">
        Stok Siap Jual: {{ number_format($stokTersedia, 1) }} kg
    </span>
</div>

<div class="glass-card rounded-2xl p-6">
    <form method="POST" action="{{ route('admin.penjualan.simpan') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold mb-1">Pembeli</label>
                <select name="pembeli_id" required class="w-full min-h-12 px-4 rounded-xl glass-input">
                    @foreach($pembelis as $pb)
                        <option value="{{ $pb->id }}">{{ $pb->nama }} (Tempo {{ $pb->tempo_hari }} hari)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold mb-1">Tanggal Jual</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            </div>
            <div>
                <label class="block font-semibold mb-1">Berat Terjual (kg)</label>
                <input type="number" step="0.1" name="berat_kg" max="{{ $stokTersedia }}" min="0.5" required class="w-full min-h-12 px-4 rounded-xl glass-input font-bold">
            </div>
            <div>
                <label class="block font-semibold mb-1">Harga Jual (Rp/kg)</label>
                <input type="number" name="harga_jual_per_kg" value="{{ $hargaHariIni->harga_jual ?? 47000 }}" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            </div>
            <div>
                <label class="block font-semibold mb-1">Tempo Pembayaran (Hari, Maks. 7)</label>
                <input type="number" name="tempo_hari" value="7" min="0" max="7" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            </div>
        </div>
        <button type="submit" class="min-h-12 px-6 rounded-xl bg-cabai hover:bg-cabai-tua text-white font-bold cursor-pointer">
            Simpan Penjualan & Alokasikan FIFO
        </button>
    </form>
</div>

<!-- Daftar Penjualan & Rincian Alokasi Petani -->
<div class="space-y-4">
    @foreach($penjualans as $pj)
        <div class="glass-card rounded-2xl p-5 space-y-3">
            <div class="flex flex-wrap justify-between items-start gap-2">
                <div>
                    <span class="text-xs font-mono text-cokelat-sedang">{{ $pj->kode_invoice }} &bull; {{ $pj->tanggal->translatedFormat('d M Y') }}</span>
                    <h3 class="font-bold text-lg">{{ $pj->pembeli->nama }}</h3>
                </div>
                <div class="text-right">
                    <span class="font-bold text-cabai text-lg">Rp{{ number_format($pj->total_tagihan, 0, ',', '.') }}</span>
                    <span class="text-xs text-cokelat-sedang block">{{ $pj->berat_kg }} kg @ Rp{{ number_format($pj->harga_jual_per_kg, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="bg-krem p-3 rounded-xl text-sm">
                <p class="font-semibold mb-1 text-cokelat-sedang">Rincian Alokasi FIFO (Otomatis ke Portal Petani):</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($pj->alokasis as $al)
                        <li><strong>{{ $al->setoran->petani->nama }}</strong> ({{ $al->setoran->kode_resi }}): <strong>{{ $al->berat_dialokasikan_kg }} kg</strong></li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endforeach
</div>
@endsection