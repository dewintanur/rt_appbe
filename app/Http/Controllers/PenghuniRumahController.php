<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenghuniRumah;
use App\Models\Rumah;
class PenghuniRumahController extends Controller
{

public function assign(Request $req)
{
    $req->validate([
        'penghuni_id' => 'required|exists:penghunis,id',
        'rumah_id' => 'required|exists:rumahs,id'
    ]);

    //  kalau sudah di rumah yang sama
    $same = PenghuniRumah::where('penghuni_id', $req->penghuni_id)
        ->where('rumah_id', $req->rumah_id)
        ->whereNull('tanggal_keluar')
        ->first();

    if ($same) {
        return response()->json([
            'message' => 'Sudah menempati rumah ini'
        ], 400);
    }

    //  keluar dari rumah lama
    PenghuniRumah::where('penghuni_id', $req->penghuni_id)
        ->whereNull('tanggal_keluar')
        ->update([
            'tanggal_keluar' => now()
        ]);

    //  kosongkan rumah tujuan
    PenghuniRumah::where('rumah_id', $req->rumah_id)
        ->whereNull('tanggal_keluar')
        ->update([
            'tanggal_keluar' => now()
        ]);

    // ✅ assign baru
    $data = PenghuniRumah::create([
        'penghuni_id' => $req->penghuni_id,
        'rumah_id' => $req->rumah_id,
        'tanggal_masuk' => now()
    ]);

    Rumah::where('id', $req->rumah_id)
        ->update(['status' => 'dihuni']);

    return response()->json([
        'message' => 'Berhasil assign',
        'data' => $data
    ]);
}}
