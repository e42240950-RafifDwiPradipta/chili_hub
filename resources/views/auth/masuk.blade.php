@extends('layouts.publik')
@section('title', 'Masuk Portal - ChiliHub')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="glass-card rounded-2xl p-6 shadow-xs">
        <h1 class="text-2xl font-bold text-cokelat-tua mb-1">Masuk ke ChiliHub</h1>
        <p class="text-cokelat-sedang mb-6">Masukkan Nomor HP dan PIN 6 digit yang diberikan admin.</p>

        @if($errors->any())
            <div class="bg-cabai-muda text-cabai-tua p-4 rounded-xl mb-5 text-base font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.proses') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block font-semibold mb-2">Nomor HP</label>
                <input type="tel" name="nomor_hp" value="{{ old('nomor_hp') }}" placeholder="Contoh: 083333333333" required
                    class="w-full min-h-[48px] px-4 rounded-xl glass-input focus:bg-white focus:border-cabai focus:outline-none">
            </div>

            <div>
                <label class="block font-semibold mb-2">PIN (6 Angka)</label>
                <input type="password" name="pin" inputmode="numeric" maxlength="6" placeholder="••••••" required
                    class="w-full min-h-[48px] px-4 rounded-xl glass-input focus:bg-white focus:border-cabai focus:outline-none tracking-widest text-xl">
            </div>

            <button type="submit" class="w-full min-h-[48px] bg-cabai hover:bg-cabai-tua text-white font-bold rounded-xl transition cursor-pointer">
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-6 p-4 bg-krem-gelap rounded-xl text-sm text-cokelat-sedang space-y-1">
            <p class="font-bold text-cokelat-tua">Akun Demo Presentasi (PIN: 123456):</p>
            <p>• Admin: <code class="font-mono text-cabai">081111111111</code></p>
            <p>• Staf Lapangan: <code class="font-mono text-cabai">082222222222</code></p>
            <p>• Petani (Pak Slamet): <code class="font-mono text-cabai">083333333333</code></p>
        </div>
    </div>
</div>
@endsection