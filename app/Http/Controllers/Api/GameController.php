<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GameController extends Controller
{
    // READ: Lihat semua Game beserta Kategori induknya
    public function index() {
        // Kita gunakan 'with' agar data kategori ikut terbawa ke dashboard
        return response()->json(Game::with('category')->get(), 200);
    }

    // CREATE: Tambah Produk (Wajib Login/JWT)
    public function store(Request $request) {
        $request->validate([
            'category_id' => 'required|exists:categories,id', // Wajib pilih game utama
            'name' => 'required|string|max:255',
            'stock' => 'required|integer',
            'price' => 'required|integer',
        ]);

        $game = Game::create([
            'category_id' => $request->category_id, // Simpan relasi kategori
            'uuid' => Str::uuid(),
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'stock' => $request->stock,
            'price' => $request->price,
        ]);

        return response()->json(['message' => 'Produk berhasil ditambah', 'data' => $game], 201);
    }

    // UPDATE: Edit produk diamond
    public function update(Request $request, $id) {
        $game = Game::find($id);
        if (!$game) return response()->json(['message' => 'Produk tidak ditemukan'], 404);

        $game->update([
            'category_id' => $request->category_id ?? $game->category_id, // Bisa pindah kategori
            'name' => $request->name ?? $game->name,
            'stock' => $request->stock ?? $game->stock,
            'price' => $request->price ?? $game->price,
            'slug' => $request->name ? Str::slug($request->name) : $game->slug,
        ]);

        return response()->json(['message' => 'Produk berhasil diupdate', 'data' => $game], 200);
    }

    // DELETE: Hapus produk dari database
    public function destroy($id) {
        $game = Game::find($id);
        if (!$game) return response()->json(['message' => 'Produk tidak ditemukan'], 404);

        $game->delete();
        return response()->json(['message' => 'Produk berhasil dihapus'], 200);
    }

    public function reduceStock($id) {
        $game = Game::find($id); // Cari produknya

        if ($game && $game->stock > 0) {
            $game->decrement('stock'); // Kurangi 1 dari kolom stok
            return response()->json(['message' => 'Stok berhasil dikurangi']);
        }

        return response()->json(['message' => 'Stok habis atau produk tidak ditemukan'], 400);
    }
}
