<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterMahasiswaRequest;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * FR-01 & FR-16: Registrasi mahasiswa lewat aplikasi mobile.
     * Berbeda dari versi web: return JSON + token, bukan redirect.
     */
    public function register(RegisterMahasiswaRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => $validated['nim'],
                'no_hp' => $validated['no_hp'],
                'kelas_id' => null,
            ]);

            return $user;
        });

        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil.',
            'user' => $user->load('mahasiswa'),
            'token' => $token,
        ], 201);
    }

    /**
     * FR-02 & FR-16: Login lewat aplikasi mobile. Return token, bukan session.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        // Hapus token lama supaya tidak menumpuk setiap login
        $user->tokens()->delete();

        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'user' => $user->load(['mahasiswa', 'dosen']),
            'token' => $token,
        ]);
    }

    /**
     * Ambil data user yang sedang login (dipakai buat cek token masih valid).
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json(
            $request->user()->load(['mahasiswa.kelas', 'dosen'])
        );
    }

    /**
     * Logout: cabut token yang sedang dipakai perangkat ini saja
     * (bukan semua device, supaya kalau login di 2 HP tidak saling logout).
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout berhasil.']);
    }
}