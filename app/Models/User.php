<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject; //

class User extends Authenticatable implements JWTSubject //
{
    use Notifiable;

    /**
     * Property ini WAJIB ADA agar data bisa disimpan ke database.
     * Masukkan kolom yang diizinkan untuk diisi secara massal.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Sembunyikan data sensitif saat data user dipanggil (opsional tapi disarankan).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Fungsi wajib JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    // Fungsi wajib JWT
    public function getJWTCustomClaims()
    {
        return [];
    }
}
