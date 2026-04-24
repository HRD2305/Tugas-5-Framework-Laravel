<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::all();
        return response()->json(['message' => 'Data semua genre', 'data' => $genres], 200);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $genre = Genre::create($request->all());
        return response()->json(['message' => 'Genre berhasil ditambahkan', 'data' => $genre], 201);
    }

    // Fitur SHOW dengan validasi Not Found
    public function show($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Data genre tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'Detail data genre', 'data' => $genre], 200);
    }

    // Fitur UPDATE dengan validasi Not Found
    public function update(Request $request, $id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Data genre tidak ditemukan untuk diupdate'], 404);
        }

        $request->validate(['name' => 'required|string|max:255']);
        $genre->update($request->all());

        return response()->json(['message' => 'Data genre berhasil diupdate', 'data' => $genre], 200);
    }

    // Fitur DESTROY dengan validasi Not Found
    public function destroy($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Data genre tidak ditemukan untuk dihapus'], 404);
        }

        $genre->delete();

        return response()->json(['message' => 'Data genre berhasil dihapus'], 200);
    }
}