<?php

namespace App\Http\Controllers;

use App\Models\HargaHarian;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Auth;

class PetaniPortalController extends Controller
{
    private function dataDasarPetani()
    {
        $petani = Auth::guard('petani')->user()->load('poktan');
        $hargaHariIni = HargaHarian::latest('tanggal')->first();
        $hargaDasar = (float) Pengaturan::ambil('harga_dasar', 12500);
        $faktor = (float) Pengaturan::ambil('faktor_harga', 0.93);
        $biayaTetap = (float) Pengaturan::ambil('biaya_tetap', 1250);
        $waAdmin = Pengaturan::ambil('wa_admin', '6281234567890');

        return compact('petani', 'hargaHariIni', 'hargaDasar', 'faktor', 'biayaTetap', 'waAdmin');
    }

    public function beranda()
    {
        $data = $this->dataDasarPetani();
        $riwayat7 = HargaHarian::orderBy('tanggal', 'desc')->take(7)->get()->reverse()->values();

        return view('petani.beranda', array_merge($data, compact('riwayat7')));
    }

    public function resi()
    {
        $data = $this->dataDasarPetani();
        $setorans = $data['petani']->setorans()->orderBy('tanggal', 'desc')->get();

        return view('petani.resi', array_merge($data, compact('setorans')));
    }

    public function kuotaJadwal()
    {
        return view('petani.kuota', $this->dataDasarPetani());
    }

    public function dijualKeMana()
    {
        $data = $this->dataDasarPetani();
        $setorans = $data['petani']->setorans()
            ->with(['alokasis.penjualan.pembeli'])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('petani.dijual', array_merge($data, compact('setorans')));
    }

    public function caraHitung()
    {
        return view('petani.hitung', $this->dataDasarPetani());
    }

    public function bantuan()
    {
        return view('petani.bantuan', $this->dataDasarPetani());
    }
}