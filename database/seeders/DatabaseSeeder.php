<?php

namespace Database\Seeders;

use App\Models\AlokasiPenjualan;
use App\Models\HargaHarian;
use App\Models\Pembeli;
use App\Models\Pengaturan;
use App\Models\Penjualan;
use App\Models\Petani;
use App\Models\Poktan;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Parameter Bisnis Awal (Sesuai Bagian 8 Dokumen)
        $params = [
            ['kunci' => 'harga_dasar', 'label' => 'Harga Dasar Minimum (Rp/kg)', 'nilai' => '12500'],
            ['kunci' => 'faktor_harga', 'label' => 'Faktor Harga (1 - Susut - Margin)', 'nilai' => '0.93'],
            ['kunci' => 'biaya_tetap', 'label' => 'Biaya Tetap per Kg (Rp)', 'nilai' => '1250'],
            ['kunci' => 'kuota_per_petani', 'label' => 'Kuota per Petani per Musim (kg)', 'nilai' => '300'],
            ['kunci' => 'kuota_total_pilot', 'label' => 'Kuota Total Tahap Pilot (kg)', 'nilai' => '3000'],
            ['kunci' => 'batas_susut_persen', 'label' => 'Batas Susut Maksimal (%)', 'nilai' => '5'],
            ['kunci' => 'tempo_bayar_maksimal', 'label' => 'Tempo Bayar Pembeli Maksimal (Hari)', 'nilai' => '7'],
            ['kunci' => 'wa_admin', 'label' => 'Nomor WhatsApp Resmi ChiliHub', 'nilai' => '6281234567890'],
        ];
        foreach ($params as $p) {
            Pengaturan::create($p);
        }

        // 2. Akun Tim ChiliHub (PIN Default: 123456)
        $admin = User::create([
            'name' => 'Admin ChiliHub',
            'nomor_hp' => '081111111111',
            'role' => 'admin',
            'pin' => Hash::make('123456'),
        ]);

        User::create([
            'name' => 'Staf Lapangan Bondowoso',
            'nomor_hp' => '082222222222',
            'role' => 'staf',
            'pin' => Hash::make('123456'),
        ]);

        // 3. Poktan Mitra di Bondowoso
        $poktan1 = Poktan::create([
            'nama' => 'Poktan Tani Makmur',
            'desa' => 'Sukosari',
            'kecamatan' => 'Sukosari',
            'ketua' => 'H. Abdul Rahman',
            'lokasi_titik_kumpul' => 'Gudang Poktan Tani Makmur, Jl. Raya Sukosari No. 12',
            'jadwal_setoran' => 'Selasa & Jumat, pukul 07.00 - 10.00 WIB',
        ]);

        $poktan2 = Poktan::create([
            'nama' => 'Poktan Sumber Rejeki',
            'desa' => 'Sumberwringin',
            'kecamatan' => 'Sumberwringin',
            'ketua' => 'Pak Sutrisno',
            'lokasi_titik_kumpul' => 'Balai Dusun Krajan, Sumberwringin',
            'jadwal_setoran' => 'Rabu & Sabtu, pukul 07.00 - 10.00 WIB',
        ]);

        // 4. Petani Mitra (PIN Default: 123456)
        $slamet = Petani::create([
            'poktan_id' => $poktan1->id,
            'nama' => 'Pak Slamet',
            'nomor_hp' => '083333333333',
            'kuota_maksimal' => 300,
            'status' => 'aktif',
            'pin' => Hash::make('123456'),
        ]);

        $budi = Petani::create([
            'poktan_id' => $poktan1->id,
            'nama' => 'Pak Budi Santoso',
            'nomor_hp' => '084444444444',
            'kuota_maksimal' => 300,
            'status' => 'aktif',
            'pin' => Hash::make('123456'),
        ]);

        $siti = Petani::create([
            'poktan_id' => $poktan2->id,
            'nama' => 'Bu Siti Aminah',
            'nomor_hp' => '085555555555',
            'kuota_maksimal' => 300,
            'status' => 'aktif',
            'pin' => Hash::make('123456'),
        ]);

        // 5. Riwayat Harga 7 Hari Terakhir (Hari ini = contoh di dokumen: Jual 47.000 -> Beli 42.460)
        $riwayatJual = [
            now()->subDays(6)->toDateString() => 44000,
            now()->subDays(5)->toDateString() => 45000,
            now()->subDays(4)->toDateString() => 44500,
            now()->subDays(3)->toDateString() => 46000,
            now()->subDays(2)->toDateString() => 46500,
            now()->subDays(1)->toDateString() => 48000,
            now()->toDateString() => 47000,
        ];

        foreach ($riwayatJual as $tgl => $jual) {
            HargaHarian::create([
                'tanggal' => $tgl,
                'harga_jual' => $jual,
                'harga_beli' => HargaHarian::hitungHargaBeli($jual, 12500, 0.93, 1250),
                'harga_dasar_dipakai' => 12500,
                'faktor_dipakai' => 0.93,
                'biaya_tetap_dipakai' => 1250,
                'diinput_oleh' => $admin->id,
            ]);
        }

        // 6. Pembeli (Pedagang Pasar & Grosir)
        $pembeli1 = Pembeli::create([
            'nama' => 'UD. Berkah Sayur (Grosir Jember)',
            'jenis' => 'grosir',
            'pembeli_tetap' => true,
            'nomor_hp' => '081299998888',
            'tempo_hari' => 7,
        ]);

        $pembeli2 = Pembeli::create([
            'nama' => 'Lapak Bu Hj. Fatimah - Pasar Induk Bondowoso',
            'jenis' => 'pedagang_pasar',
            'pembeli_tetap' => true,
            'nomor_hp' => '081277776666',
            'tempo_hari' => 3,
        ]);

        // 7. Contoh Setoran & Penjualan (Alokasi FIFO)
        $setoran1 = Setoran::create([
            'kode_resi' => 'RS-' . now()->subDays(2)->format('Ymd') . '-001',
            'petani_id' => $slamet->id,
            'tanggal' => now()->subDays(2)->toDateString(),
            'berat_kg' => 85,
            'sisa_berat_fifo' => 0, // Sudah habis terjual via FIFO
            'susut_sortasi_persen' => 3.5,
            'harga_beli_per_kg' => 41995,
            'total_bayar' => 85 * 41995,
            'status_bayar' => 'sudah_dibayar',
            'catatan' => 'Cabai rawit C-41 petik pagi, warna merah merata.',
        ]);

        $setoran2 = Setoran::create([
            'kode_resi' => 'RS-' . now()->format('Ymd') . '-002',
            'petani_id' => $slamet->id,
            'tanggal' => now()->toDateString(),
            'berat_kg' => 60,
            'sisa_berat_fifo' => 45, // 15 kg sudah dialokasikan ke penjualan
            'susut_sortasi_persen' => 2.8,
            'harga_beli_per_kg' => 42460,
            'total_bayar' => 60 * 42460,
            'status_bayar' => 'diproses',
            'catatan' => 'Kualitas grade A.',
        ]);

        $penjualan1 = Penjualan::create([
            'kode_invoice' => 'INV-' . now()->format('Ymd') . '-001',
            'pembeli_id' => $pembeli1->id,
            'tanggal' => now()->toDateString(),
            'berat_kg' => 100,
            'harga_jual_per_kg' => 47000,
            'total_tagihan' => 100 * 47000,
            'jatuh_tempo' => now()->addDays(7)->toDateString(),
            'status_bayar' => 'belum_lunas',
        ]);

        // Alokasi FIFO: 85 kg dari setoran1 + 15 kg dari setoran2 = 100 kg
        AlokasiPenjualan::create([
            'setoran_id' => $setoran1->id,
            'penjualan_id' => $penjualan1->id,
            'berat_dialokasikan_kg' => 85,
        ]);

        AlokasiPenjualan::create([
            'setoran_id' => $setoran2->id,
            'penjualan_id' => $penjualan1->id,
            'berat_dialokasikan_kg' => 15,
        ]);
    }
}