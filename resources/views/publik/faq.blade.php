@extends('layouts.publik')
@section('title', 'FAQ & Kontak - ChiliHub')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl md:text-3xl font-bold">Pertanyaan Umum (FAQ) & Kontak</h1>

    <div class="space-y-3">
        <div class="glass-card rounded-2xl p-5">
            <h3 class="font-bold text-lg text-cabai">Bagaimana jika cabai saya ada yang busuk saat disetor?</h3>
            <p class="text-cokelat-sedang mt-1">Cabai yang jelas busuk atau rusak dipisahkan sebelum ditimbang. Seluruh berat cabai baik yang masuk timbangan dibayar 100% sesuai harga hari itu.</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <h3 class="font-bold text-lg text-cabai">Mengapa ada kuota 300 kg per petani?</h3>
            <p class="text-cokelat-sedang mt-1">Pada tahap pilot (total 3 ton untuk sekitar 10 petani), pembatasan kuota bertujuan menjaga pemerataan serapan dan kestabilan arus kas pembayaran.</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <h3 class="font-bold text-lg text-cabai">Bagaimana cara mendapatkan akun & PIN untuk masuk?</h3>
            <p class="text-cokelat-sedang mt-1">Setelah petani terdaftar melalui ketua Poktan, Admin ChiliHub akan membuatkan akun beserta PIN 6 digit yang dikirim ke WhatsApp petani.</p>
        </div>
    </div>

    <div class="glass-chip rounded-2xl p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-bold text-lg">Butuh Bantuan Langsung?</h2>
            <p class="text-cokelat-sedang">Layanan tim lapangan aktif Senin–Sabtu, pukul 07.00 – 16.00 WIB.</p>
        </div>
        <a href="https://wa.me/{{ $waAdmin }}" target="_blank" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-xl bg-daun text-white font-bold">
            Chat WhatsApp Admin
        </a>
    </div>
</div>
@endsection