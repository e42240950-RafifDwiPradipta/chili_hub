@extends('layouts.admin')
@section('title', 'Setoran & Resi - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Catat Setoran Petani & Resi Digital</h1>

<div class="glass-card rounded-2xl p-6"
     x-data="{ berat: 10, hargaBeli: {{ $hargaHariIni->harga_beli ?? 0 }} }">
    <form method="POST" action="{{ route('admin.setoran.simpan') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold mb-1">Pilih Petani Mitra</label>
                <select name="petani_id" required class="w-full min-h-12 px-4 rounded-xl glass-input">
                    @foreach($petanis as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->poktan->nama ?? '-' }}) — Sisa Kuota: {{ number_format($p->sisa_kuota, 0) }} kg</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold mb-1">Tanggal Setoran</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            </div>
            <div>
                <label class="block font-semibold mb-1">Berat Bersih Lolos Sortasi (kg)</label>
                <input type="number" step="0.1" name="berat_kg" x-model.number="berat" min="0.5" required class="w-full min-h-12 px-4 rounded-xl glass-input font-bold">
            </div>
            <div>
                <label class="block font-semibold mb-1">Susut Sortasi (%) <span class="text-xs font-normal text-cokelat-sedang">(Kontrol internal)</span></label>
                <input type="number" step="0.1" name="susut_sortasi_persen" value="2.5" min="0" max="100" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            </div>
        </div>
        <div>
            <label class="block font-semibold mb-1">Catatan Kualitas (Opsional)</label>
            <input type="text" name="catatan" placeholder="Contoh: Petik pagi, warna merah merata" class="w-full min-h-12 px-4 rounded-xl glass-input">
        </div>

        <div class="p-4 bg-krem-gelap rounded-xl flex justify-between items-center">
            <span class="font-semibold">Estimasi Total Bayar (Harga acuan Rp{{ number_format($hargaHariIni->harga_beli ?? 0, 0, ',', '.') }}/kg):</span>
            <span class="text-2xl font-bold text-cabai">Rp<span x-text="Math.round(berat * hargaBeli).toLocaleString('id-ID')"></span></span>
        </div>

        <button type="submit" class="min-h-12 px-6 rounded-xl bg-cabai hover:bg-cabai-tua text-white font-bold cursor-pointer">
            Simpan & Terbitkan Resi
        </button>
    </form>
</div>

<!-- Daftar Setoran -->
<div class="glass-card rounded-2xl overflow-hidden">
    <div class="p-5 border-b border-krem-garis flex flex-wrap justify-between items-center gap-3">
        <h2 class="font-bold text-lg">Daftar Setoran & Resi</h2>
        <form method="GET" class="flex gap-2">
            <select name="petani_id" class="min-h-12 px-3 rounded-xl glass-input text-sm">
                <option value="">Semua Petani</option>
                @foreach($petanis as $p)
                    <option value="{{ $p->id }}" {{ request('petani_id') == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
            <button type="submit" class="min-h-12 px-4 rounded-xl bg-krem-gelap font-semibold text-sm cursor-pointer">Filter</button>
        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-krem-gelap">
                <tr>
                    <th class="p-4">Resi & Tanggal</th>
                    <th class="p-4">Petani</th>
                    <th class="p-4">Berat / Sisa FIFO</th>
                    <th class="p-4">Total Bayar</th>
                    <th class="p-4">Status & Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-krem-garis">
                @foreach($setorans as $s)
                    @php
                        $hp = preg_replace('/^0/', '62', $s->petani->nomor_hp);
                        $pesanResi = "Halo {$s->petani->nama}, berikut Resi Setoran ChiliHub:\nNo: {$s->kode_resi}\nTanggal: {$s->tanggal->format('d/m/Y')}\nBerat: {$s->berat_kg} kg\nHarga: Rp" . number_format($s->harga_beli_per_kg,0,',','.') . "/kg\nTotal: Rp" . number_format($s->total_bayar,0,',','.');
                    @endphp
                    <tr>
                        <td class="p-4">
                            <strong class="block font-mono">{{ $s->kode_resi }}</strong>
                            <span class="text-xs text-cokelat-sedang">{{ $s->tanggal->translatedFormat('d M Y') }}</span>
                        </td>
                        <td class="p-4 font-semibold">{{ $s->petani->nama }}</td>
                        <td class="p-4">{{ $s->berat_kg }} kg <span class="text-xs text-cokelat-sedang block">Sisa stok: {{ $s->sisa_berat_fifo }} kg</span></td>
                        <td class="p-4 font-bold text-cabai">Rp{{ number_format($s->total_bayar, 0, ',', '.') }}</td>
                        <td class="p-4 space-y-1">
                            <div class="flex flex-wrap gap-2">
                                <a href="https://wa.me/{{ $hp }}?text={{ urlencode($pesanResi) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-daun text-white text-xs font-bold">
                                    Kirim WA
                                </a>
                                @if($s->status_bayar !== 'sudah_dibayar')
                                    <form method="POST" action="{{ route('admin.setoran.bayar', $s) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-krem-gelap font-semibold text-xs cursor-pointer">Tandai Lunas</button>
                                    </form>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-daun-muda text-daun text-xs font-semibold">Sudah Dibayar</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection