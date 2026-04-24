<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::all();
        return response()->json(['message' => 'Data semua author', 'data' => $authors], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string'
        ]);
        $author = Author::create($request->all());
        return response()->json(['message' => 'Author berhasil ditambahkan', 'data' => $author], 201);
    }

    // Fitur SHOW dengan validasi Not Found
    public function show($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Data author tidak ditemukan'], 404);
        }

        return response()->json(['message' => 'Detail data author', 'data' => $author], 200);
    }

    // Fitur UPDATE dengan validasi Not Found
    public function update(Request $request, $id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Data author tidak ditemukan untuk diupdate'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string'
        ]);
        
        $author->update($request->all());

        return response()->json(['message' => 'Data author berhasil diupdate', 'data' => $author], 200);
    }

    // Fitur DESTROY dengan validasi Not Found
    public function destroy($id)
    {
        $author = Author::find($id);

        if (!$author) {
            return response()->json(['message' => 'Data author tidak ditemukan untuk dihapus'], 404);
        }

        $author->delete();

        return response()->json(['message' => 'Data author berhasil dihapus'], 200);
    }
}