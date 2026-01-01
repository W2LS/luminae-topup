<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Daftarkan kolom agar bisa diisi (Mass Assignment)
    protected $fillable = ['name', 'slug', 'thumbnail'];

    // Relasi: Satu Kategori (Game) punya banyak Produk Diamond
    public function games()
    {
        return $this->hasMany(Game::class, 'category_id');
    }
}
