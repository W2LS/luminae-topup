<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request) {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed', // Wajib ada password_confirmation!
        ]);

        // 2. Jika Validasi Gagal (Kirim error dalam bentuk Array, bukan String JSON)
        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422); // Gunakan 422 agar fetch di frontend masuk ke blok 'else'
        }

        // 3. Simpan User (Pastikan di Model User sudah ada $fillable)
        $user = User::create([
            'name' => $request->get('name'),
            'email' => $request->get('email'),
            'password' => Hash::make($request->get('password')),
        ]);

        // 4. Generate Token JWT
        $token = JWTAuth::fromUser($user);

        return response()->json([
            'success' => true,
            'user'    => $user,
            'token'   => $token
        ], 201);
    }

    public function login(Request $request) {
        $credentials = $request->only('email', 'password');

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Email atau Password Salah'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'token'   => $token
        ]);
    }

    public function logout() {
        try {
            // 1. Batalkan token yang sedang aktif agar tidak bisa dipakai lagi
            JWTAuth::invalidate(JWTAuth::getToken());

            // 2. Karena ini dipanggil dari sidebar (link <a>), kita redirect ke halaman welcome
            return redirect('/')->with('message', 'Berhasil logout');
        } catch (\Exception $e) {
            // Jika gagal (misal token sudah expired), tetap arahkan ke depan
            return redirect('/');
        }
    }
}
