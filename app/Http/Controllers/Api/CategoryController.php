<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // Lihat semua Kategori Game
    public function index() {
        return response()->json(Category::all(), 200);
    }

    // Tambah Kategori Baru (Admin Only)
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'thumbnail' => 'nullable|string'
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name), 
            'thumbnail' => $request->thumbnail
        ]);

        return response()->json(['message' => 'Kategori berhasil dibuat', 'data' => $category], 201);
    }
}
