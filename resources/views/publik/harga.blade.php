@extends('layouts.publik')
@section('title', 'Harga Hari Ini - ChiliHub')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl md:text-3xl font-bold">Papan Harga Cabai Rawit C-41</h1>

    <!-- 3 Kartu Ringkasan Harga -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="glass-card-cabai rounded-2xl p-5">
            <p class="text-sm font-semibold text-cokelat-sedang">Harga Beli ke Petani</p>
            <p class="text-[40px] leading-tight font-bold text-cabai my-1">
                Rp{{ number_format($hargaHariIni->harga_beli ?? 0, 0, ',', '.') }}<span class="text-base font-normal">/kg</span>
            </p>
            <p class="text-xs text-cokelat-sedang">Diterima penuh atas berat lolos sortasi</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm font-semibold text-cokelat-sedang">Harga Jual Pasar / Grosir</p>
            <p class="text-3xl font-bold text-cokelat-tua my-2">
                Rp{{ number_format($hargaHariIni->harga_jual ?? 0, 0, ',', '.') }}<span class="text-base font-normal">/kg</span>
            </p>
            <p class="text-xs text-cokelat-sedang">Harga acuan penjualan ChiliHub hari ini</p>
        </div>
        <div class="glass-chip rounded-2xl p-5">
            <p class="text-sm font-semibold text-cokelat-sedang">Harga Dasar (Batas Bawah)</p>
            <p class="text-3xl font-bold text-daun my-2">
                Rp{{ number_format($hargaDasar, 0, ',', '.') }}<span class="text-base font-normal">/kg</span>
            </p>
            <p class="text-xs text-cokelat-sedang">Jaring pengaman saat harga pasar anjlok</p>
        </div>
    </div>

    <!-- Grafik Sederhana 7 Hari (CSS Bar Ringan Tanpa Berat di Sinyal Lemah) -->
    <div class="glass-card rounded-2xl p-6">
        <h2 class="text-lg font-bold mb-4">Tren Harga Beli Petani (7 Hari Terakhir)</h2>
        @php $maxHarga = $riwayat7->max('harga_beli') ?: 50000; @endphp
        <div class="grid grid-cols-7 gap-2 items-end h-44 pt-6 border-b border-krem-garis pb-2">
            @foreach($riwayat7 as $item)
                @php $persen = max(15, round(($item->harga_beli / $maxHarga) * 100)); @endphp
                <div class="flex flex-col items-center justify-end h-full">
                    <span class="text-xs font-bold text-cabai mb-1">{{ number_format($item->harga_beli / 1000, 1) }}k</span>
                    <div class="w-full max-w-[36px] bg-cabai rounded-t-lg" style="height: {{ $persen }}%"></div>
                </div>
            @endforeach
        </div>
        <div class="grid grid-cols-7 gap-2 pt-2 text-center text-xs text-cokelat-sedang">
            @foreach($riwayat7 as $item)
                <span>{{ $item->tanggal->format('d/m') }}</span>
            @endforeach
        </div>
    </div>

    <!-- Tabel Riwayat Harga -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-5 border-b border-krem-garis">
            <h2 class="text-lg font-bold">Riwayat Harga (30 Hari Terakhir)</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-krem-gelap text-sm">
                    <tr>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Harga Jual Pasar</th>
                        <th class="p-4">Harga Beli Petani</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-krem-garis">
                    @foreach($riwayat30 as $row)
                        <tr>
                            <td class="p-4">{{ $row->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="p-4">Rp{{ number_format($row->harga_jual, 0, ',', '.') }}/kg</td>
                            <td class="p-4 font-bold text-cabai">Rp{{ number_format($row->harga_beli, 0, ',', '.') }}/kg</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection