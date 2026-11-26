<?php

namespace App\Http\Controllers;

use App\Models\AlokasiPenjualan;
use App\Models\HargaHarian;
use App\Models\LogAktivitas;
use App\Models\Pembeli;
use App\Models\Pengaturan;
use App\Models\Penjualan;
use App\Models\Petani;
use App\Models\Poktan;
use App\Models\Setoran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private function catatLog($aksi, $detail)
    {
        LogAktivitas::create([
            'user_id' => Auth::id(),
            'aksi' => $aksi,
            'detail' => $detail,
        ]);
    }

    private function hanyaAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses khusus Admin ChiliHub.');
        }
    }

    // 1. DASBOR KPI & PERINGATAN
    public function dasbor()
    {
        $this->hanyaAdmin();

        $totalDibeliKg = Setoran::sum('berat_kg');
        $totalTerjualKg = Penjualan::sum('berat_kg');
        $kuotaPilot = (float) Pengaturan::ambil('kuota_total_pilot', 3000);
        $batasSusut = (float) Pengaturan::ambil('batas_susut_persen', 5);

        $rataSusut = Setoran::avg('susut_sortasi_persen') ?? 0;

        // Hitung proporsi terjual lewat pembeli tetap (target >= 70%)
        $terjualPembeliTetap = Penjualan::whereHas('pembeli', fn($q) => $q->where('pembeli_tetap', true))->sum('berat_kg');
        $persenPembeliTetap = $totalTerjualKg > 0 ? round(($terjualPembeliTetap / $totalTerjualKg) * 100, 1) : 0;

        // Estimasi margin aktual dari total penjualan vs modal beli setoran terkait
        $totalNilaiJual = Penjualan::sum('total_tagihan');
        $totalNilaiBeli = Setoran::sum('total_bayar');
        $persenMargin = $totalNilaiJual > 0 ? round((($totalNilaiJual - $totalNilaiBeli) / $totalNilaiJual) * 100, 2) : 0;

        // Peringatan Otomatis
        $hargaHariIni = HargaHarian::whereDate('tanggal', today())->first();
        $piutangTerlambat = Penjualan::with('pembeli')
            ->where('status_bayar', 'belum_lunas')
            ->whereDate('jatuh_tempo', '<', today())
            ->get();
        $setoranSusutTinggi = Setoran::with('petani')
            ->where('susut_sortasi_persen', '>', $batasSusut)
            ->latest('tanggal')
            ->take(5)
            ->get();

        return view('admin.dasbor', compact(
            'totalDibeliKg', 'totalTerjualKg', 'kuotaPilot', 'batasSusut',
            'rataSusut', 'persenPembeliTetap', 'persenMargin',
            'hargaHariIni', 'piutangTerlambat', 'setoranSusutTinggi'
        ));
    }

    // 2. HARGA PASAR (KHUSUS ADMIN)
    public function hargaPasar()
    {
        $this->hanyaAdmin();

        $hargaDasar = (float) Pengaturan::ambil('harga_dasar', 12500);
        $faktor = (float) Pengaturan::ambil('faktor_harga', 0.93);
        $biayaTetap = (float) Pengaturan::ambil('biaya_tetap', 1250);
        $riwayat = HargaHarian::orderBy('tanggal', 'desc')->take(14)->get();
        $hargaKemarin = HargaHarian::whereDate('tanggal', '<', today())->latest('tanggal')->first();

        return view('admin.harga', compact('hargaDasar', 'faktor', 'biayaTetap', 'riwayat', 'hargaKemarin'));
    }

    public function simpanHargaPasar(Request $request)
    {
        $this->hanyaAdmin();

        $request->validate([
            'tanggal' => 'required|date',
            'harga_jual' => 'required|numeric|min:1000',
        ]);

        $hargaDasar = (float) Pengaturan::ambil('harga_dasar', 12500);
        $faktor = (float) Pengaturan::ambil('faktor_harga', 0.93);
        $biayaTetap = (float) Pengaturan::ambil('biaya_tetap', 1250);

        $hargaBeli = HargaHarian::hitungHargaBeli($request->harga_jual, $hargaDasar, $faktor, $biayaTetap);

        HargaHarian::updateOrCreate(
            ['tanggal' => $request->tanggal],
            [
                'harga_jual' => $request->harga_jual,
                'harga_beli' => $hargaBeli,
                'harga_dasar_dipakai' => $hargaDasar,
                'faktor_dipakai' => $faktor,
                'biaya_tetap_dipakai' => $biayaTetap,
                'diinput_oleh' => Auth::id(),
            ]
        );

        $this->catatLog('Input Harga Pasar', "Tanggal {$request->tanggal}: Jual Rp" . number_format($request->harga_jual) . " -> Beli Petani Rp" . number_format($hargaBeli));

        return back()->with('sukses', 'Harga pasar berhasil disimpan dan langsung tampil ke petani.');
    }

    // 3. SETORAN & RESI DIGITAL (ADMIN & STAF LAPANGAN)
    public function setoran(Request $request)
    {
        $petanis = Petani::with('poktan')->where('status', 'aktif')->get();
        $hargaHariIni = HargaHarian::latest('tanggal')->first();

        $query = Setoran::with('petani.poktan')->orderBy('tanggal', 'desc')->orderBy('id', 'desc');
        if ($request->filled('petani_id')) {
            $query->where('petani_id', $request->petani_id);
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }
        $setorans = $query->get();

        return view('admin.setoran', compact('petanis', 'hargaHariIni', 'setorans'));
    }

    public function simpanSetoran(Request $request)
    {
        $request->validate([
            'petani_id' => 'required|exists:petanis,id',
            'tanggal' => 'required|date',
            'berat_kg' => 'required|numeric|min:0.5',
            'susut_sortasi_persen' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string|max:500',
        ]);

        $petani = Petani::findOrFail($request->petani_id);
        if ($request->berat_kg > $petani->sisa_kuota) {
            return back()->withErrors(['berat_kg' => "Berat melebihi sisa kuota {$petani->nama} ({$petani->sisa_kuota} kg)."])->withInput();
        }

        // Ambil harga pada tanggal setoran atau harga terbaru
        $hargaRef = HargaHarian::whereDate('tanggal', $request->tanggal)->first() ?? HargaHarian::latest('tanggal')->first();
        if (!$hargaRef) {
            return back()->withErrors(['tanggal' => 'Harga pasar belum diinput Admin. Hubungi Admin terlebih dahulu.']);
        }

        $hargaBeli = $hargaRef->harga_beli;
        $totalBayar = round($request->berat_kg * $hargaBeli);
        $kodeResi = 'RS-' . date('Ymd', strtotime($request->tanggal)) . '-' . str_pad(Setoran::count() + 1, 3, '0', STR_PAD_LEFT);

        Setoran::create([
            'kode_resi' => $kodeResi,
            'petani_id' => $petani->id,
            'tanggal' => $request->tanggal,
            'berat_kg' => $request->berat_kg,
            'sisa_berat_fifo' => $request->berat_kg,
            'susut_sortasi_persen' => $request->susut_sortasi_persen,
            'harga_beli_per_kg' => $hargaBeli,
            'total_bayar' => $totalBayar,
            'status_bayar' => 'belum',
            'catatan' => $request->catatan,
        ]);

        $this->catatLog('Catat Setoran', "{$kodeResi} - {$petani->nama} ({$request->berat_kg} kg @ Rp" . number_format($hargaBeli) . ")");

        return back()->with('sukses', "Setoran berhasil dicatat! Resi {$kodeResi} siap dikirim ke WhatsApp petani.");
    }

    public function tandaiSetoranDibayar(Setoran $setoran)
    {
        $setoran->update(['status_bayar' => 'sudah_dibayar']);
        $this->catatLog('Pembayaran Petani', "Resi {$setoran->kode_resi} ({$setoran->petani->nama}) ditandai Sudah Dibayar.");

        return back()->with('sukses', "Status resi {$setoran->kode_resi} diperbarui menjadi Sudah Dibayar.");
    }

    // 4. PENJUALAN & ALOKASI FIFO OTOMATIS
    public function penjualan()
    {
        $this->hanyaAdmin();

        $pembelis = Pembeli::all();
        $penjualans = Penjualan::with(['pembeli', 'alokasis.setoran.petani'])->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->get();
        $stokTersedia = Setoran::sum('sisa_berat_fifo');
        $hargaHariIni = HargaHarian::latest('tanggal')->first();

        return view('admin.penjualan', compact('pembelis', 'penjualans', 'stokTersedia', 'hargaHariIni'));
    }

    public function simpanPenjualan(Request $request)
    {
        $this->hanyaAdmin();

        $request->validate([
            'pembeli_id' => 'required|exists:pembelis,id',
            'tanggal' => 'required|date',
            'berat_kg' => 'required|numeric|min:0.5',
            'harga_jual_per_kg' => 'required|numeric|min:1000',
            'tempo_hari' => 'required|integer|min:0|max:30',
        ]);

        $stokTersedia = Setoran::sum('sisa_berat_fifo');
        if ($request->berat_kg > $stokTersedia) {
            return back()->withErrors(['berat_kg' => "Stok cabai belum terjual hanya tersedia {$stokTersedia} kg."])->withInput();
        }

        DB::transaction(function () use ($request) {
            $kodeInvoice = 'INV-' . date('Ymd', strtotime($request->tanggal)) . '-' . str_pad(Penjualan::count() + 1, 3, '0', STR_PAD_LEFT);
            $jatuhTempo = date('Y-m-d', strtotime($request->tanggal . " + {$request->tempo_hari} days"));

            $penjualan = Penjualan::create([
                'kode_invoice' => $kodeInvoice,
                'pembeli_id' => $request->pembeli_id,
                'tanggal' => $request->tanggal,
                'berat_kg' => $request->berat_kg,
                'harga_jual_per_kg' => $request->harga_jual_per_kg,
                'total_tagihan' => round($request->berat_kg * $request->harga_jual_per_kg),
                'jatuh_tempo' => $jatuhTempo,
                'status_bayar' => $request->tempo_hari == 0 ? 'lunas' : 'belum_lunas',
            ]);

            // ALGORITMA ALOKASI FIFO (Dari Setoran Terlama yang masih punya sisa_berat_fifo > 0)
            $sisaKebutuhan = (float) $request->berat_kg;
            $setoranFifo = Setoran::where('sisa_berat_fifo', '>', 0)
                ->orderBy('tanggal', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            foreach ($setoranFifo as $setoran) {
                if ($sisaKebutuhan <= 0) break;

                $ambil = min((float) $setoran->sisa_berat_fifo, $sisaKebutuhan);

                AlokasiPenjualan::create([
                    'setoran_id' => $setoran->id,
                    'penjualan_id' => $penjualan->id,
                    'berat_dialokasikan_kg' => $ambil,
                ]);

                $setoran->decrement('sisa_berat_fifo', $ambil);
                $sisaKebutuhan -= $ambil;
            }

            $this->catatLog('Catat Penjualan & FIFO', "{$kodeInvoice} terjual {$request->berat_kg} kg & otomatis dialokasikan secara FIFO.");
        });

        return back()->with('sukses', 'Penjualan berhasil dicatat dan stok petani terlama otomatis dialokasikan (FIFO).');
    }

    // 5. PIUTANG PEMBELI
   public function piutang()
    {
        $this->hanyaAdmin();

        $tagihans = Penjualan::with('pembeli')
            ->orderByRaw("CASE WHEN status_bayar = 'belum_lunas' THEN 0 ELSE 1 END")
            ->orderBy('jatuh_tempo', 'asc')
            ->get();

        return view('admin.piutang', compact('tagihans'));
    }

    public function tandaiPiutangLunas(Penjualan $penjualan)
    {
        $this->hanyaAdmin();

        $penjualan->update(['status_bayar' => 'lunas']);
        $this->catatLog('Piutang Lunas', "Invoice {$penjualan->kode_invoice} ({$penjualan->pembeli->nama}) ditandai Lunas.");

        return back()->with('sukses', "Tagihan {$penjualan->kode_invoice} berhasil ditandai Lunas.");
    }

    // 6. PETANI & POKTAN
    public function petaniPoktan()
    {
        $this->hanyaAdmin();

        $poktans = Poktan::withCount('petanis')->get();
        $petanis = Petani::with('poktan')->get();
        $kuotaDefault = Pengaturan::ambil('kuota_per_petani', 300);

        return view('admin.petani', compact('poktans', 'petanis', 'kuotaDefault'));
    }

    public function simpanPoktan(Request $request)
    {
        $this->hanyaAdmin();

        $request->validate([
            'nama' => 'required|string',
            'desa' => 'required|string',
            'kecamatan' => 'required|string',
            'ketua' => 'required|string',
            'lokasi_titik_kumpul' => 'nullable|string',
            'jadwal_setoran' => 'nullable|string',
        ]);

        Poktan::create($request->all());
        $this->catatLog('Tambah Poktan', "Menambahkan Poktan {$request->nama} ({$request->desa}).");

        return back()->with('sukses', 'Data Poktan berhasil ditambahkan.');
    }

    public function simpanPetani(Request $request)
    {
        $this->hanyaAdmin();

        $request->validate([
            'poktan_id' => 'required|exists:poktans,id',
            'nama' => 'required|string',
            'nomor_hp' => 'required|string|unique:petanis,nomor_hp',
            'kuota_maksimal' => 'required|numeric|min:1',
            'pin' => 'required|digits:6',
        ]);

        Petani::create([
            'poktan_id' => $request->poktan_id,
            'nama' => $request->nama,
            'nomor_hp' => $request->nomor_hp,
            'kuota_maksimal' => $request->kuota_maksimal,
            'status' => 'aktif',
            'pin' => Hash::make($request->pin),
        ]);

        $this->catatLog('Tambah Petani', "Mendaftarkan petani {$request->nama} ({$request->nomor_hp}).");

        return back()->with('sukses', "Akun petani {$request->nama} berhasil dibuat dengan PIN {$request->pin}.");
    }

    public function resetPinPetani(Request $request, Petani $petani)
    {
        $this->hanyaAdmin();

        $pinBaru = '123456';
        $petani->update(['pin' => Hash::make($pinBaru)]);
        $this->catatLog('Reset PIN Petani', "PIN {$petani->nama} direset ke {$pinBaru}.");

        return back()->with('sukses', "PIN {$petani->nama} berhasil direset menjadi {$pinBaru}.");
    }

    // 7. PEMBELI
    public function pembeli()
    {
        $this->hanyaAdmin();

        $pembelis = Pembeli::withCount('penjualans')->withSum('penjualans', 'berat_kg')->get();
        return view('admin.pembeli', compact('pembelis'));
    }

    public function simpanPembeli(Request $request)
    {
        $this->hanyaAdmin();

        $request->validate([
            'nama' => 'required|string',
            'jenis' => 'required|in:pedagang_pasar,grosir',
            'nomor_hp' => 'required|string',
            'tempo_hari' => 'required|integer|min:0|max:30',
        ]);

        Pembeli::create([
            'nama' => $request->nama,
            'jenis' => $request->jenis,
            'pembeli_tetap' => $request->has('pembeli_tetap'),
            'nomor_hp' => $request->nomor_hp,
            'tempo_hari' => $request->tempo_hari,
        ]);

        $this->catatLog('Tambah Pembeli', "Menambahkan pembeli {$request->nama}.");
        return back()->with('sukses', 'Data pembeli berhasil disimpan.');
    }

    // 8. LAPORAN & EKSPOR CSV
    public function laporan()
    {
        $this->hanyaAdmin();

        $setorans = Setoran::with('petani.poktan')->orderBy('tanggal', 'desc')->get();
        $penjualans = Penjualan::with('pembeli')->orderBy('tanggal', 'desc')->get();

        return view('admin.laporan', compact('setorans', 'penjualans'));
    }

    public function eksporCsv()
    {
        $this->hanyaAdmin();

        $filename = 'laporan-chilihub-' . date('Y-m-d') . '.csv';
        $setorans = Setoran::with('petani.poktan')->orderBy('tanggal', 'desc')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($setorans) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Kode Resi', 'Tanggal', 'Nama Petani', 'Poktan', 'Berat (kg)', 'Susut (%)', 'Harga Beli/kg', 'Total Bayar', 'Status Bayar']);

            foreach ($setorans as $s) {
                fputcsv($file, [
                    $s->kode_resi,
                    $s->tanggal->format('Y-m-d'),
                    $s->petani->nama,
                    $s->petani->poktan->nama ?? '-',
                    $s->berat_kg,
                    $s->susut_sortasi_persen,
                    $s->harga_beli_per_kg,
                    $s->total_bayar,
                    $s->status_bayar,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 9. PENGATURAN PARAMETER & LOG AKTIVITAS
    public function pengaturan()
    {
        $this->hanyaAdmin();

        $pengaturans = Pengaturan::all();
        return view('admin.pengaturan', compact('pengaturans'));
    }

    public function simpanPengaturan(Request $request)
    {
        $this->hanyaAdmin();

        foreach ($request->except('_token') as $kunci => $nilai) {
            $item = Pengaturan::where('kunci', $kunci)->first();
            if ($item && $item->nilai != $nilai) {
                $lama = $item->nilai;
                $item->update(['nilai' => $nilai]);
                $this->catatLog('Ubah Parameter', "{$item->label} diubah dari '{$lama}' menjadi '{$nilai}'");
            }
        }

        return back()->with('sukses', 'Parameter bisnis berhasil diperbarui dan dicatat di Log Aktivitas.');
    }

    public function logAktivitas()
    {
        $this->hanyaAdmin();

        $logs = LogAktivitas::with('user')->latest()->take(100)->get();
        return view('admin.log', compact('logs'));
    }
}