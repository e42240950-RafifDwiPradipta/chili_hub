@extends('layouts.admin')
@section('title', 'Pembeli - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Data Pembeli (Pedagang Pasar & Grosir)</h1>

<div class="glass-card rounded-2xl p-5">
    <form method="POST" action="{{ route('admin.pembeli.simpan') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end">
        @csrf
        <input type="text" name="nama" placeholder="Nama Pembeli / Lapak" required class="min-h-12 px-4 rounded-xl glass-input">
        <select name="jenis" class="min-h-12 px-4 rounded-xl glass-input">
            <option value="pedagang_pasar">Pedagang Pasar</option>
            <option value="grosir">Grosir</option>
        </select>
        <input type="tel" name="nomor_hp" placeholder="Nomor WhatsApp" required class="min-h-12 px-4 rounded-xl glass-input">
        <label class="flex items-center gap-2 min-h-12 px-3 bg-krem rounded-xl border border-krem-garis text-sm font-semibold">
            <input type="checkbox" name="pembeli_tetap" value="1" checked> Pembeli Tetap (LOI)
        </label>
        <input type="hidden" name="tempo_hari" value="7">
        <button type="submit" class="min-h-12 bg-cabai text-white font-bold rounded-xl cursor-pointer">Tambah</button>
    </form>
</div>

<div class="glass-card rounded-2xl overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-krem-gelap">
            <tr>
                <th class="p-4">Nama Pembeli</th>
                <th class="p-4">Kategori</th>
                <th class="p-4">Status Kontrak</th>
                <th class="p-4">Total Pembelian</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-krem-garis">
            @foreach($pembelis as $pb)
                <tr>
                    <td class="p-4"><strong>{{ $pb->nama }}</strong><span class="block text-xs text-cokelat-sedang">{{ $pb->nomor_hp }}</span></td>
                    <td class="p-4 capitalize">{{ str_replace('_', ' ', $pb->jenis) }}</td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $pb->pembeli_tetap ? 'bg-daun-muda text-daun' : 'bg-krem-gelap' }}">
                            {{ $pb->pembeli_tetap ? 'Pembeli Tetap' : 'Insidental' }}
                        </span>
                    </td>
                    <td class="p-4 font-bold">{{ number_format($pb->penjualans_sum_berat_kg ?? 0, 1) }} kg ({{ $pb->penjualans_count }}x)</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection