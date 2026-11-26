@extends('layouts.admin')
@section('title', 'Pengaturan Parameter - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Pengaturan Parameter Bisnis</h1>
<p class="text-cokelat-sedang">Perubahan di sini berlaku untuk perhitungan harga berikutnya tanpa mengubah histori setoran lama, dan otomatis tercatat di Log Aktivitas.</p>

<div class="glass-card rounded-2xl p-6">
    <form method="POST" action="{{ route('admin.pengaturan.simpan') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($pengaturans as $pg)
                <div>
                    <label class="block font-semibold mb-1">{{ $pg->label }}</label>
                    <input type="text" name="{{ $pg->kunci }}" value="{{ $pg->nilai }}" required
                           class="w-full min-h-12 px-4 rounded-xl glass-input font-semibold">
                </div>
            @endforeach
        </div>
        <button type="submit" class="min-h-12 px-6 rounded-xl bg-cabai text-white font-bold cursor-pointer">
            Simpan Perubahan Parameter
        </button>
    </form>
</div>
@endsection