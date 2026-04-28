<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use App\Models\Penghuni;
use App\Models\PenghuniRumah;
use App\Models\Pengeluaran;
use Carbon\Carbon;

class PembayaranController extends Controller
{
    //  LIST HISTORY SEMUA
    public function index()
    {
        return Pembayaran::with('penghuni')->latest()->get();
    }

    //  STORE (BULANAN / TAHUNAN)
    public function store(Request $req)
    {
        $req->validate([
            'penghuni_id' => 'required|exists:penghunis,id',
            'bulan' => 'required|string',
            'tahun' => 'required|integer',
            'jenis' => 'required|in:satpam,kebersihan',
            'durasi' => 'required|integer|min:1|max:12'
        ]);

        $penghuni = Penghuni::findOrFail($req->penghuni_id);

        //  cek penghuni aktif
        $aktif = PenghuniRumah::where('penghuni_id', $penghuni->id)
            ->whereNull('tanggal_keluar')
            ->first();

        if ($penghuni->status === 'kontrak' && !$aktif) {
            return response()->json([
                'error' => 'Penghuni kontrak tidak sedang menempati rumah'
            ], 400);
        }

        $jumlah = $req->jenis === 'satpam' ? 100000 : 15000;
        $hasil = [];

        for ($i = 0; $i < $req->durasi; $i++) {

            $tanggal = Carbon::parse($req->bulan . ' 1 ' . $req->tahun)
                ->addMonths($i);

            $bulan = $tanggal->format('F');
            $tahunLoop = $tanggal->year;

            $cek = Pembayaran::where('penghuni_id', $req->penghuni_id)
                ->where('bulan', $bulan)
                ->where('tahun', $tahunLoop)
                ->where('jenis', $req->jenis)
                ->first();

            if (!$cek) {
                $hasil[] = Pembayaran::create([
                    'penghuni_id' => $req->penghuni_id,
                    'bulan' => $bulan,
                    'tahun' => $tahunLoop,
                    'jenis' => $req->jenis,
                    'jumlah' => $jumlah,
                    'status' => 'lunas'
                ]);
            }
        }

        if (empty($hasil)) {
            return response()->json([
                'error' => 'Semua bulan sudah dibayar'
            ], 400);
        }

        return response()->json([
            'message' => 'Pembayaran berhasil',
            'data' => $hasil
        ]);
    }

    //  BELUM BAYAR BULAN INI
    public function belumBayar()
    {
        $bulan = now()->format('F');
        $tahun = now()->year;

        $sudah = Pembayaran::where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->pluck('penghuni_id');

        return Penghuni::whereNotIn('id', $sudah)->get();
    }

    //  HISTORY PER PENGHUNI
    public function history($id)
    {
        return Pembayaran::with('penghuni')
            ->where('penghuni_id', $id)
            ->orderBy('tahun', 'desc')
            ->orderByRaw("
                FIELD(bulan,
                'January','February','March','April','May','June',
                'July','August','September','October','November','December')
            ")
            ->get();
    }

    //  SUMMARY PEMBAYARAN SAJA
    public function summary()
    {
        return Pembayaran::selectRaw("
            bulan,
            SUM(jumlah) as total
        ")
            ->groupBy('bulan')
            ->get();
    }

    //  SUMMARY FULL (GRAFIK) 
    public function summaryFull()
    {
        $tahun = now()->year;

        $pemasukan = Pembayaran::selectRaw("
        bulan,
        SUM(jumlah) as pemasukan
    ")
            ->where('tahun', $tahun)
            ->groupBy('bulan')
            ->get();

        $pengeluaran = Pengeluaran::selectRaw("
        MONTHNAME(tanggal) as bulan,
        SUM(jumlah) as pengeluaran
    ")
            ->whereYear('tanggal', $tahun)
            ->groupByRaw("MONTH(tanggal), MONTHNAME(tanggal)")
            ->get();

        return response()->json([
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran
        ]);
    }

    //  DETAIL BULANAN
    public function detailBulanan($bulan)
    {
        $monthNumber = Carbon::parse($bulan)->month;

        return response()->json([
            'pemasukan' => Pembayaran::with('penghuni')
                ->where('bulan', $bulan)
                ->get(),

            'pengeluaran' => Pengeluaran::whereMonth('tanggal', $monthNumber)
                ->get()
        ]);
    }
    public function saldo()
    {
        $tahun = now()->year;

        $totalPemasukan = Pembayaran::where('tahun', $tahun)->sum('jumlah');
        $totalPengeluaran = Pengeluaran::whereYear('tanggal', $tahun)->sum('jumlah');

        return response()->json([
            'pemasukan' => (int) $totalPemasukan,
            'pengeluaran' => (int) $totalPengeluaran,
            'saldo' => (int) ($totalPemasukan - $totalPengeluaran)
        ]);
    }
}