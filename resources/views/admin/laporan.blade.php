@extends('layouts.admin')
@section('title', 'Laporan Musim - ChiliHub')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-3">
    <h1 class="text-2xl font-bold">Laporan Operasional Pilot</h1>
    <a href="{{ route('admin.laporan.csv') }}" class="min-h-12 px-5 inline-flex items-center rounded-xl bg-daun text-white font-bold">
        Ekspor CSV / Excel
    </a>
</div>

<div class="glass-card rounded-2xl p-6 space-y-4">
    <h2 class="font-bold text-lg">Ringkasan Setoran Masuk</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-krem-gelap">
                <tr>
                    <th class="p-3">Resi</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3">Petani</th>
                    <th class="p-3">Berat</th>
                    <th class="p-3">Susut</th>
                    <th class="p-3">Total Bayar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-krem-garis">
                @foreach($setorans as $s)
                    <tr>
                        <td class="p-3 font-mono">{{ $s->kode_resi }}</td>
                        <td class="p-3">{{ $s->tanggal->format('d/m/Y') }}</td>
                        <td class="p-3">{{ $s->petani->nama }}</td>
                        <td class="p-3">{{ $s->berat_kg }} kg</td>
                        <td class="p-3">{{ $s->susut_sortasi_persen }}%</td>
                        <td class="p-3 font-bold">Rp{{ number_format($s->total_bayar, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection