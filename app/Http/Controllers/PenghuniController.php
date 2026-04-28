<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penghuni;
use App\Models\PenghuniRumah;

class PenghuniController extends Controller
{
    public function index()
    {
        return Penghuni::latest()->get()->map(function ($p) {

            $aktif = PenghuniRumah::where('penghuni_id', $p->id)
                ->whereNull('tanggal_keluar')
                ->exists();

            $p->is_aktif = $aktif;

            return $p;
        });
    }

    public function store(Request $req)
    {
        $data = $req->validate([
            'nama' => 'required',
            'no_telp' => 'required',
            'status' => 'required|in:tetap,kontrak',
            'is_menikah' => 'required',
            'foto_ktp' => 'nullable|image|max:2048'
        ]);

        if ($req->hasFile('foto_ktp')) {
            $path = $req->file('foto_ktp')->store('ktp', 'public');
            $data['foto_ktp'] = $path; 
        }

        return Penghuni::create($data);
    }

    public function update(Request $req, $id)
    {
        $data = Penghuni::findOrFail($id);

        if ($req->hasFile('foto_ktp')) {
            $path = $req->file('foto_ktp')->store('ktp', 'public');
            $data->foto_ktp = $path;
        }

        $data->update([
            'nama' => $req->nama,
            'no_telp' => $req->no_telp,
            'status' => $req->status,
            'is_menikah' => $req->is_menikah
        ]);

        return $data;
    }

    public function destroy($id)
    {
        Penghuni::destroy($id);
        return response()->json(['msg' => 'deleted']);
    }
}