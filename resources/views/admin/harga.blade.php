@extends('layouts.admin')
@section('title', 'Harga Pasar - ChiliHub')

@section('content')
<h1 class="text-2xl font-bold">Kelola Harga Pasar Harian</h1>

<div class="glass-card rounded-2xl p-6"
     x-data="{
        hargaJual: {{ $hargaKemarin->harga_jual ?? 47000 }},
        hargaDasar: {{ $hargaDasar }},
        faktor: {{ $faktor }},
        biayaTetap: {{ $biayaTetap }},
        hargaKemarin: {{ $hargaKemarin->harga_jual ?? 0 }},
        get hasilHitung() {
            let h = Math.round((this.hargaJual * this.faktor) - this.biayaTetap);
            return Math.max(this.hargaDasar, h);
        },
        get selisihPersen() {
            if (!this.hargaKemarin) return 0;
            return Math.abs(((this.hargaJual - this.hargaKemarin) / this.hargaKemarin) * 100).toFixed(1);
        }
     }">
    <form method="POST" action="{{ route('admin.harga.simpan') }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold mb-1">Tanggal Berlaku</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full min-h-12 px-4 rounded-xl glass-input">
            </div>
            <div>
                <label class="block font-semibold mb-1">Harga Jual Pasar / Grosir (Rp/kg)</label>
                <input type="number" name="harga_jual" x-model.number="hargaJual" min="1000" step="100" required class="w-full min-h-12 px-4 rounded-xl glass-input font-bold text-lg">
            </div>
        </div>

        <!-- Peringatan Perubahan Drastis (> 15% dari kemarin) -->
        <div x-show="selisihPersen > 15" x-cloak class="p-4 rounded-xl bg-cabai-muda text-cabai-tua font-semibold text-sm">
            Peringatan: Harga jual berubah drastis sebesar <span x-text="selisihPersen"></span>% dibanding harga sebelumnya (Rp{{ number_format($hargaKemarin->harga_jual ?? 0, 0, ',', '.') }}). Pastikan angka sudah benar sebelum menyimpan.
        </div>

        <!-- Pratinjau Otomatis Harga Beli Petani -->
        <div class="p-5 bg-krem-gelap rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="text-sm text-cokelat-sedang block">Pratinjau Harga Beli ke Petani (Otomatis)</span>
                <span class="text-xs text-cokelat-sedang">Rumus: max({{ number_format($hargaDasar,0,',','.') }}, (Harga Jual &times; {{ $faktor }}) &minus; {{ number_format($biayaTetap,0,',','.') }})</span>
            </div>
            <div class="text-3xl font-bold text-cabai">
                Rp<span x-text="hasilHitung.toLocaleString('id-ID')"></span>/kg
            </div>
        </div>

        <button type="submit" class="min-h-12 px-6 rounded-xl bg-cabai hover:bg-cabai-tua text-white font-bold cursor-pointer">
            Simpan & Tampilkan ke Petani
        </button>
    </form>
</div>

<!-- Riwayat Harga -->
<div class="glass-card rounded-2xl overflow-hidden">
    <div class="p-5 border-b border-krem-garis font-bold">Riwayat Harga Terbaru</div>
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-krem-gelap text-sm">
                <tr>
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Harga Jual</th>
                    <th class="p-4">Harga Beli Petani</th>
                    <th class="p-4">Parameter Dipakai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-krem-garis">
                @foreach($riwayat as $r)
                    <tr>
                        <td class="p-4">{{ $r->tanggal->translatedFormat('d M Y') }}</td>
                        <td class="p-4">Rp{{ number_format($r->harga_jual, 0, ',', '.') }}/kg</td>
                        <td class="p-4 font-bold text-cabai">Rp{{ number_format($r->harga_beli, 0, ',', '.') }}/kg</td>
                        <td class="p-4 text-xs text-cokelat-sedang">Faktor {{ $r->faktor_dipakai }} | Biaya Rp{{ number_format($r->biaya_tetap_dipakai, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection