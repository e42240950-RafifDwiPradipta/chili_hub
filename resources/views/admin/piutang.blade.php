@extends('layouts.admin')
@section('title', 'Piutang Pembeli - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Pantauan Piutang Pembeli</h1>

<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-krem-gelap">
                <tr>
                    <th class="p-4">Invoice & Pembeli</th>
                    <th class="p-4">Total Tagihan</th>
                    <th class="p-4">Jatuh Tempo</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-krem-garis">
                @foreach($tagihans as $t)
                    @php
                        $terlambat = $t->status_bayar === 'belum_lunas' && $t->jatuh_tempo->lt(today());
                        $hp = preg_replace('/^0/', '62', $t->pembeli->nomor_hp);
                        $pesanTagih = "Halo {$t->pembeli->nama}, mengingatkan tagihan ChiliHub ({$t->kode_invoice}) sebesar Rp" . number_format($t->total_tagihan,0,',','.') . " dengan jatuh tempo {$t->jatuh_tempo->format('d/m/Y')}. Terima kasih.";
                    @endphp
                    <tr>
                        <td class="p-4">
                            <strong class="block font-mono">{{ $t->kode_invoice }}</strong>
                            <span>{{ $t->pembeli->nama }}</span>
                        </td>
                        <td class="p-4 font-bold">Rp{{ number_format($t->total_tagihan, 0, ',', '.') }}</td>
                        <td class="p-4">{{ $t->jatuh_tempo->translatedFormat('d M Y') }}</td>
                        <td class="p-4">
                            @if($t->status_bayar === 'lunas')
                                <span class="px-3 py-1 rounded-full bg-daun-muda text-daun font-semibold">Lunas</span>
                            @elseif($terlambat)
                                <span class="px-3 py-1 rounded-full bg-cabai-muda text-cabai-tua font-semibold">Terlambat</span>
                            @else
                                <span class="px-3 py-1 rounded-full bg-krem-gelap font-semibold">Belum Jatuh Tempo</span>
                            @endif
                        </td>
                        <td class="p-4 flex flex-wrap gap-2">
                            @if($t->status_bayar !== 'lunas')
                                <a href="https://wa.me/{{ $hp }}?text={{ urlencode($pesanTagih) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-daun text-white text-xs font-bold">
                                    Ingatkan WA
                                </a>
                                <form method="POST" action="{{ route('admin.piutang.lunas', $t) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-krem-gelap font-semibold text-xs cursor-pointer">Tandai Lunas</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection