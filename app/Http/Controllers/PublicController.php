<?php

namespace App\Http\Controllers;

use App\Models\HargaHarian;
use App\Models\Pengaturan;
use App\Models\Poktan;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    private function dataUmum()
    {
        $hargaHariIni = HargaHarian::latest('tanggal')->first();
        $hargaDasar = (float) Pengaturan::ambil('harga_dasar', 12500);
        $faktor = (float) Pengaturan::ambil('faktor_harga', 0.93);
        $biayaTetap = (float) Pengaturan::ambil('biaya_tetap', 1250);
        $waAdmin = Pengaturan::ambil('wa_admin', '6281234567890');
        $poktans = Poktan::all();

        return compact('hargaHariIni', 'hargaDasar', 'faktor', 'biayaTetap', 'waAdmin', 'poktans');
    }

    public function beranda()
    {
        return view('publik.beranda', $this->dataUmum());
    }

    public function hargaHariIni()
    {
        $data = $this->dataUmum();
        $riwayat30 = HargaHarian::orderBy('tanggal', 'desc')->take(30)->get();
        $riwayat7 = $riwayat30->take(7)->reverse()->values();

        return view('publik.harga', array_merge($data, compact('riwayat30', 'riwayat7')));
    }

    public function caraKerja()
    {
        return view('publik.cara-kerja', $this->dataUmum());
    }

    public function untukPetani()
    {
        return view('publik.untuk-petani', $this->dataUmum());
    }

    public function kirimMinatPetani(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nomor_hp' => 'required|string|max:20',
            'desa' => 'required|string|max:100',
            'poktan' => 'required|string|max:100',
            'volume' => 'required|numeric|min:1',
        ]);

        $waAdmin = Pengaturan::ambil('wa_admin', '6281234567890');
        $pesan = "Halo Admin ChiliHub, saya petani ingin mendaftar kemitraan:\n"
            . "- Nama: {$request->nama}\n"
            . "- No. HP: {$request->nomor_hp}\n"
            . "- Desa: {$request->desa}\n"
            . "- Poktan: {$request->poktan}\n"
            . "- Perkiraan Panen: {$request->volume} kg";

        return redirect()->away("https://wa.me/{$waAdmin}?text=" . urlencode($pesan));
    }

    public function untukPembeli()
    {
        return view('publik.untuk-pembeli', $this->dataUmum());
    }

    public function kirimMinatPembeli(Request $request)
    {
        $request->validate([
            'nama_usaha' => 'required|string|max:100',
            'jenis' => 'required|string',
            'nomor_hp' => 'required|string|max:20',
            'kebutuhan_kg' => 'required|numeric|min:1',
        ]);

        $waAdmin = Pengaturan::ambil('wa_admin', '6281234567890');
        $pesan = "Halo Tim ChiliHub, saya tertarik bermitra sebagai pembeli:\n"
            . "- Nama/Usaha: {$request->nama_usaha}\n"
            . "- Kategori: {$request->jenis}\n"
            . "- No. HP: {$request->nomor_hp}\n"
            . "- Estimasi Kebutuhan: {$request->kebutuhan_kg} kg/minggu";

        return redirect()->away("https://wa.me/{$waAdmin}?text=" . urlencode($pesan));
    }

    public function tentangKami()
    {
        return view('publik.tentang', $this->dataUmum());
    }

    public function faqKontak()
    {
        return view('publik.faq', $this->dataUmum());
    }
}