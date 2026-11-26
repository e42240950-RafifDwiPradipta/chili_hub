@extends('layouts.publik')
@section('title', 'Untuk Pembeli - ChiliHub')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl md:text-3xl font-bold">Pasokan Cabai Rawit C-41 untuk Pedagang & Grosir</h1>

    <div class="glass-card rounded-2xl p-6 space-y-3">
        <h2 class="text-xl font-bold text-cabai">Keunggulan Bermitra dengan ChiliHub</h2>
        <ul class="list-disc list-inside space-y-2 text-cokelat-tua">
            <li><strong>Pasokan Rutin & Terjadwal:</strong> Konsolidasi panen dari petani mitra Bondowoso (target pilot 3 ton/musim).</li>
            <li><strong>Kualitas Tersortir:</strong> Cabai busuk/rusak sudah dipisahkan di titik kumpul Poktan sebelum timbang.</li>
            <li><strong>Tempo Pembayaran Fleksibel:</strong> Fasilitas tempo pembayaran maksimal <strong>7 hari</strong> dengan komitmen beli (LOI).</li>
        </ul>
    </div>

    <div class="glass-card rounded-2xl p-6">
        <h2 class="text-xl font-bold mb-1">Ajukan Kemitraan Pembeli</h2>
        <p class="text-cokelat-sedang mb-5">Terhubung langsung dengan tim penjualan ChiliHub melalui WhatsApp.</p>

        <form method="POST" action="{{ route('untuk-pembeli.kirim') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Nama Pemilik / Usaha</label>
                    <input type="text" name="nama_usaha" required class="w-full min-h-[48px] px-4 rounded-xl glass-input">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Kategori Pembeli</label>
                    <select name="jenis" class="w-full min-h-[48px] px-4 rounded-xl glass-input">
                        <option value="Pedagang Pasar">Pedagang Pasar</option>
                        <option value="Grosir / Pengepul Besar">Grosir / Pengepul Besar</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Nomor WhatsApp</label>
                    <input type="tel" name="nomor_hp" required class="w-full min-h-[48px] px-4 rounded-xl glass-input">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Estimasi Kebutuhan per Minggu (kg)</label>
                    <input type="number" name="kebutuhan_kg" min="10" required class="w-full min-h-[48px] px-4 rounded-xl glass-input">
                </div>
            </div>
            <button type="submit" class="min-h-[48px] px-6 bg-cabai hover:bg-cabai-tua text-white font-bold rounded-xl cursor-pointer">
                Hubungi Tim Penjualan via WhatsApp
            </button>
        </form>
    </div>
</div>
@endsection