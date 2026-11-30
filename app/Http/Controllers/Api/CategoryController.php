<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Daftar kategori berhasil diambil',
            'data' => Category::latest()->get()
        ], 200);
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'category_id' => 'required|exists:categories,id',
        'judul' => 'required|string|max:255',
        'isi' => 'required|string',
        'lokasi' => 'required|string|max:255',
    ]);

    $complaint = $request->user()->complaints()->create([
        ...$validated,
        'status' => 'pending',
    ]);

    return response()->json([
        'message' => 'Laporan berhasil dikirim',
        'data' => $complaint,
    ], 201);
}

    public function show(string $id)
    {
        $category = Category::findOrFail($id);

        return response()->json([
            'data' => $category
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $category->update($validated);

        return response()->json([
            'message' => 'Kategori berhasil diperbarui',
            'data' => $category,
        ], 200);
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        if ($category->complaints()->exists()) {
            return response()->json([
                'message' => 'Kategori masih digunakan oleh laporan'
            ], 409);
        }

        $category->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus'
        ], 200);
    }
}
