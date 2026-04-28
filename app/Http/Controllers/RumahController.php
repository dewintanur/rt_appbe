<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use Illuminate\Http\Request;

class RumahController extends Controller
{
    public function index()
    {
        return Rumah::with([
            'penghuniHistory.penghuni',
            'penghuniAktif.penghuni',
            'pembayarans.penghuni'
        ])->get()->map(function ($r) {
            return [
                'id' => $r->id,
                'nomor' => $r->nomor,
                'status' => $r->status,

                'penghuni_aktif' => $r->penghuniAktif,
                'penghuni_history' => $r->penghuniHistory,
                'pembayarans' => $r->pembayarans
            ];
        });
    }
    public function store(Request $req)
    {
        return Rumah::create($req->all());
    }

    public function show($id)
    {
        return Rumah::findOrFail($id);
    }

    public function update(Request $req, $id)
    {
        $data = Rumah::findOrFail($id);
        $data->update($req->all());
        return $data;
    }

    public function destroy($id)
    {
        Rumah::destroy($id);
        return response()->json(['msg' => 'deleted']);
    }
}