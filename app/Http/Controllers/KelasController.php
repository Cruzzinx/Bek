<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        // Ambil semua data kelas dan kirim sebagai JSON
        return response()->json(Kelas::all());
    }

    public function store(Request $request)
    {
        // Validasi input supaya tidak kosong
        $request->validate([
            'nama_kelas' => 'required|string|max:100',
        ]);

        // Simpan data ke database
        $kelas = Kelas::create([
            'nama_kelas' => $request->nama_kelas
        ]);

        // Kirim respons JSON
        return response()->json([
            'message' => 'Kelas berhasil ditambahkan',
            'data' => $kelas
        ]);
    }
}
