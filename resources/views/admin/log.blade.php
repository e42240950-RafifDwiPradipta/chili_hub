@extends('layouts.admin')
@section('title', 'Log Aktivitas - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Log Aktivitas Sistem</h1>

<div class="glass-card rounded-2xl overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-krem-gelap">
            <tr>
                <th class="p-4">Waktu</th>
                <th class="p-4">Pengguna</th>
                <th class="p-4">Aksi</th>
                <th class="p-4">Detail</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-krem-garis">
            @foreach($logs as $l)
                <tr>
                    <td class="p-4 text-xs text-cokelat-sedang">{{ $l->created_at->format('d/m/Y H:i') }}</td>
                    <td class="p-4 font-semibold">{{ $l->user->name ?? 'Sistem' }}</td>
                    <td class="p-4"><span class="px-2.5 py-1 rounded bg-krem-gelap font-semibold text-xs">{{ $l->aksi }}</span></td>
                    <td class="p-4">{{ $l->detail }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection