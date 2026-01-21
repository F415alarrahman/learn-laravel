<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return response()->json([
            'value' => 1,
            'message' => 'Register berhasil!',
            'data' => [
                'id' => $user->id,            // <- ini yang dipakai Flutter
                'name' => $user->name,
                'email' => $user->email,
            ],
        ], 200);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json([
                'value' => 0,
                'message' => 'Email atau password salah!',
            ], 200);
        }

        return response()->json([
            'value' => 1,
            'message' => 'Login berhasil!',
            'data' => [
                'id' => $user->id,            // <- simpan ini di Flutter
                'name' => $user->name,
                'email' => $user->email,
            ],
        ], 200);
    }
}
