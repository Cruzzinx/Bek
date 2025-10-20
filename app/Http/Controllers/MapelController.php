<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index($kelas_id)
    {
        return response()->json(Mapel::where('kelas_id', $kelas_id)->get());
    }

    public function store(Request $request)
    {
        $mapel = Mapel::create([
            'nama_mapel' => $request->nama_mapel,
            'kelas_id' => $request->kelas_id
        ]);
        return response()->json($mapel);
    }
}
