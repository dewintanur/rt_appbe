<?php
// app/Http/Controllers/PengeluaranController.php
namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengeluaranController extends Controller
{
    // list
    public function index()
    {
        return Pengeluaran::latest()->get();
    }

    // tambah
public function store(Request $req)
{
    $data = $req->validate([
        'nama' => 'required',
        'jumlah' => 'required|numeric',
        'tipe' => 'required|in:rutin,tambahan'
    ]);

    $data['tanggal'] = now();

    return Pengeluaran::create($data);
}

    // hapus
    public function destroy($id)
    {
        Pengeluaran::destroy($id);
        return response()->json(['msg' => 'deleted']);
    }
    public function generateRutin()
{
    $bulanIni = now()->format('Y-m');

    // cek sudah ada belum
    $cek = Pengeluaran::where('tipe', 'rutin')
        ->whereMonth('tanggal', now()->month)
        ->exists();

    if ($cek) {
        return response()->json(['msg' => 'Sudah dibuat bulan ini']);
    }

    $list = [
        ['nama' => 'Gaji Satpam', 'jumlah' => 1000000],
        ['nama' => 'Kebersihan', 'jumlah' => 300000],
    ];

    foreach ($list as $item) {
        Pengeluaran::create([
            'nama' => $item['nama'],
            'jumlah' => $item['jumlah'],
            'tanggal' => now(),
            'tipe' => 'rutin'
        ]);
    }

    return response()->json(['msg' => 'Pengeluaran rutin dibuat']);
}
}