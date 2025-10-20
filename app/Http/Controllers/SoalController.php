<?php

namespace App\Http\Controllers;

use App\Models\Soal;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SoalImport;

class SoalController extends Controller
{
    public function index($mapel_id)
    {
        return response()->json(
            Soal::where('mapel_id', $mapel_id)->get()
        );
    }

    public function store(Request $request)
    {
        $soal = Soal::create($request->all());
        return response()->json($soal);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new SoalImport, $request->file('file'));

        return response()->json(['message' => 'Soal berhasil diimport']);
    }

    public function getByMapel($mapel_id)
    {
        $soal = Soal::where('mapel_id', $mapel_id)->get();
        return response()->json($soal);
    }

}
