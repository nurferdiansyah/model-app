<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Media;


class MediaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $media = Media::all();

        return response()->json([
            'success' => true,
            'message' => 'Data media berhasil diambil',
            'data' => $media
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->json([
            'success' => true,
            'message' => 'Create media endpoint'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    try {
        $validated = $request->validate([
            'mahasiswa_id' => 'required',
            'kategori_id' => 'required',
            'judul' => 'required',
            'deskripsi' => 'nullable',
            'judul_penelitian' => 'required',
            'tahun_terbit' => 'required',
            'link_media' => 'nullable',
            'gambar_cover' => 'nullable'
        ]);

        $media = Media::create($validated);

        return response()->json([
            'message' => 'Data berhasil disimpan',
            'data' => $media
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Gagal menyimpan data',
            'error' => $e->getMessage()
        ], 500);
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $media = Media::find($id);

        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $media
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
        try {
        // CARI DATA
        $media = Media::findOrFail($id);

        // VALIDASI
        $validated = $request->validate([
            'mahasiswa_id' => 'required',
            'kategori_id' => 'required',
            'judul' => 'required',
            'deskripsi' => 'nullable',
            'judul_penelitian' => 'required',
            'tahun_terbit' => 'required',
            'link_media' => 'nullable',
            'gambar_cover' => 'nullable'
        ]);

        // UPDATE DATA
        $media->update($validated);

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $media
        ], 200);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'message' => 'Data tidak ditemukan'
        ], 404);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Gagal update data',
            'error' => $e->getMessage()
        ], 500);
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $media = Media::find($id);

        if (!$media) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
