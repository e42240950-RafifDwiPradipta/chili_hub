@extends('layouts.admin')
@section('title', 'Petani & Poktan - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Data Petani Mitra & Poktan</h1>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Tambah Petani -->
    <div class="glass-card rounded-2xl p-5">
        <h2 class="font-bold text-lg mb-4">Daftarkan Petani Baru</h2>
        <form method="POST" action="{{ route('admin.petani.simpan') }}" class="space-y-3">
            @csrf
            <select name="poktan_id" required class="w-full min-h-12 px-4 rounded-xl glass-input">
                @foreach($poktans as $pk)
                    <option value="{{ $pk->id }}">{{ $pk->nama }} ({{ $pk->desa }})</option>
                @endforeach
            </select>
            <input type="text" name="nama" placeholder="Nama Petani" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            <input type="tel" name="nomor_hp" placeholder="Nomor HP (untuk login)" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            <div class="grid grid-cols-2 gap-3">
                <input type="number" name="kuota_maksimal" value="{{ $kuotaDefault }}" placeholder="Kuota (kg)" required class="w-full min-h-12 px-4 rounded-xl glass-input">
                <input type="text" name="pin" value="123456" maxlength="6" placeholder="PIN 6 Digit" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            </div>
            <button type="submit" class="w-full min-h-12 bg-cabai text-white font-bold rounded-xl cursor-pointer">Simpan Petani</button>
        </form>
    </div>

    <!-- Tambah Poktan -->
    <div class="glass-card rounded-2xl p-5">
        <h2 class="font-bold text-lg mb-4">Tambah Kelompok Tani (Poktan)</h2>
        <form method="POST" action="{{ route('admin.poktan.simpan') }}" class="space-y-3">
            @csrf
            <input type="text" name="nama" placeholder="Nama Poktan" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            <div class="grid grid-cols-2 gap-3">
                <input type="text" name="desa" placeholder="Desa" required class="w-full min-h-12 px-4 rounded-xl glass-input">
                <input type="text" name="kecamatan" placeholder="Kecamatan" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            </div>
            <input type="text" name="ketua" placeholder="Nama Ketua Poktan" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            <input type="text" name="lokasi_titik_kumpul" placeholder="Lokasi Titik Kumpul" class="w-full min-h-12 px-4 rounded-xl glass-input">
            <input type="text" name="jadwal_setoran" placeholder="Jadwal Setoran (Misal: Selasa & Jumat 07.00)" class="w-full min-h-12 px-4 rounded-xl glass-input">
            <button type="submit" class="w-full min-h-12 bg-cokelat-tua text-white font-bold rounded-xl cursor-pointer">Simpan Poktan</button>
        </form>
    </div>
</div>

<!-- Daftar Petani -->
<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-krem-gelap">
                <tr>
                    <th class="p-4">Nama & HP</th>
                    <th class="p-4">Poktan</th>
                    <th class="p-4">Kuota Terpakai</th>
                    <th class="p-4">Reset PIN</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-krem-garis">
                @foreach($petanis as $pt)
                    <tr>
                        <td class="p-4"><strong>{{ $pt->nama }}</strong><span class="block text-xs text-cokelat-sedang">{{ $pt->nomor_hp }}</span></td>
                        <td class="p-4">{{ $pt->poktan->nama ?? '-' }}</td>
                        <td class="p-4">{{ number_format($pt->kuota_terpakai, 0) }} / {{ number_format($pt->kuota_maksimal, 0) }} kg</td>
                        <td class="p-4">
                            <form method="POST" action="{{ route('admin.petani.reset-pin', $pt) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-krem-gelap text-xs font-bold cursor-pointer">Reset ke 123456</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection