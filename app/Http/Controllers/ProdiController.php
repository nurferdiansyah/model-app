<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Prodi;


class ProdiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodi = Prodi::all();

        return response()->json([
            'success' => true,
            'message' => 'Data prodi berhasil diambil',
            'data' => $prodi
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return response()->json([
            'success' => true,
            'message' => 'Halaman tambah prodi (API tidak menggunakan form)'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
             'nama_prodi' => 'required',
             'singkatan' => 'required'
             ]);

        $prodi = Prodi::create([
            'nama_prodi' => $request->nama_prodi,
            'singkatan' => $request->singkatan
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
            'data' => $prodi
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditemukan',
            'data' => $prodi
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama_prodi' => 'required',
            'singkatan' => 'required'
        ]);

        $prodi->update([
            'nama_prodi' => $request->nama_prodi,
            'singkatan' => $request->singkatan
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $prodi
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $prodi = Prodi::find($id);

        if (!$prodi) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $prodi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
