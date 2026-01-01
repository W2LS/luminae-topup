<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    // WAJIB: Tambahkan 'category_id' di dalam array ini!
    protected $fillable = [
        'category_id',
        'uuid',
        'name',
        'slug',
        'stock',
        'price'
    ];

    // Definisi relasi agar bisa dipanggil dengan 'with' di Controller
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
