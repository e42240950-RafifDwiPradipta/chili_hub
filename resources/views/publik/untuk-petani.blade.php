@extends('layouts.publik')
@section('title', 'Untuk Petani - ChiliHub')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl md:text-3xl font-bold">Kemitraan untuk Petani Cabai Rawit C-41</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="glass-card rounded-2xl p-6">
            <h2 class="text-xl font-bold text-cabai mb-3">Manfaat Bergabung</h2>
            <ul class="space-y-2 text-cokelat-tua list-disc list-inside">
                <li>Harga beli mengikuti pasar secara transparan.</li>
                <li>Dilindungi batas bawah Rp{{ number_format($hargaDasar, 0, ',', '.') }}/kg saat panen raya.</li>
                <li>Pembayaran jelas dan tercatat lewat resi digital.</li>
                <li>Tahu persis ke mana cabai Anda dijual.</li>
            </ul>
        </div>
        <div class="glass-card rounded-2xl p-6">
            <h2 class="text-xl font-bold text-cabai mb-3">Syarat Tahap Pilot</h2>
            <ul class="space-y-2 text-cokelat-tua list-disc list-inside">
                <li>Menanam varietas cabai rawit <strong>C-41</strong> di wilayah Bondowoso.</li>
                <li>Tergabung dalam Kelompok Tani (Poktan) mitra.</li>
                <li>Kuota setoran awal <strong>300 kg per petani per musim</strong>.</li>
                <li>Bersedia menyetor sesuai jadwal titik kumpul Poktan.</li>
            </ul>
        </div>
    </div>

    <div class="glass-card rounded-2xl p-6">
        <h2 class="text-xl font-bold mb-1">Formulir Minat Bergabung</h2>
        <p class="text-cokelat-sedang mb-5">Isi data singkat di bawah, data akan langsung diteruskan ke WhatsApp Admin ChiliHub.</p>

        <form method="POST" action="{{ route('untuk-petani.kirim') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required class="w-full min-h-[48px] px-4 rounded-xl glass-input">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Nomor HP / WhatsApp</label>
                    <input type="tel" name="nomor_hp" required class="w-full min-h-[48px] px-4 rounded-xl glass-input">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Desa / Kecamatan</label>
                    <input type="text" name="desa" required class="w-full min-h-[48px] px-4 rounded-xl glass-input">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Nama Poktan</label>
                    <input type="text" name="poktan" required class="w-full min-h-[48px] px-4 rounded-xl glass-input">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Perkiraan Volume Panen (kg)</label>
                <input type="number" name="volume" min="1" max="300" required class="w-full min-h-[48px] px-4 rounded-xl glass-input">
            </div>
            <button type="submit" class="min-h-[48px] px-6 bg-cabai hover:bg-cabai-tua text-white font-bold rounded-xl cursor-pointer">
                Kirim Minat lewat WhatsApp
            </button>
        </form>
    </div>
</div>
@endsection