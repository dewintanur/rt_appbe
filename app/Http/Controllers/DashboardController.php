<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Rumah;
use App\Models\Penghuni;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $tahun = now()->year;

        //  PEMASUKAN PER BULAN (FILTER TAHUN)
        $pemasukan = Pembayaran::selectRaw("
            bulan,
            SUM(jumlah) as total
        ")
        ->where('tahun', $tahun)
        ->groupBy('bulan')
        ->get()
        ->keyBy('bulan');

        //  PENGELUARAN PER BULAN
        $pengeluaran = Pengeluaran::selectRaw("
            MONTHNAME(tanggal) as bulan,
            SUM(jumlah) as total
        ")
        ->whereYear('tanggal', $tahun)
        ->groupByRaw("MONTH(tanggal), MONTHNAME(tanggal)")
        ->get()
        ->keyBy('bulan');

        $bulanList = [
            "January","February","March","April","May","June",
            "July","August","September","October","November","December"
        ];

        $summary = [];

        foreach ($bulanList as $b) {
            $summary[] = [
                'bulan' => $b,
                'pemasukan' => (int) ($pemasukan[$b]->total ?? 0),
                'pengeluaran' => (int) ($pengeluaran[$b]->total ?? 0)
            ];
        }

        //  TOTAL (REAL)
        $totalMasuk = Pembayaran::where('tahun', $tahun)->sum('jumlah');
        $totalKeluar = Pengeluaran::whereYear('tanggal', $tahun)->sum('jumlah');

        return response()->json([
            'saldo' => $totalMasuk - $totalKeluar,
            'total_pemasukan' => (int) $totalMasuk,
            'total_pengeluaran' => (int) $totalKeluar,
            'summary' => $summary,

            'rumah_dihuni' => Rumah::where('status', 'dihuni')->count(),
            'rumah_kosong' => Rumah::where('status', 'kosong')->count(),

            'total_penghuni' => Penghuni::count(),
            'penghuni_tetap' => Penghuni::where('status', 'tetap')->count(),
            'penghuni_kontrak' => Penghuni::where('status', 'kontrak')->count()
        ]);
    }
}