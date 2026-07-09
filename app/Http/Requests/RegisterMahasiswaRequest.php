<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // guest boleh mengakses form registrasi
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:20', 'unique:mahasiswas,nim'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'regex:/^08[0-9]{8,11}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            'nim.unique' => 'NIM sudah terdaftar sebelumnya.',
            'email.unique' => 'Email sudah terdaftar sebelumnya.',
            'no_hp.regex' => 'Format No. HP tidak valid (contoh: 081234567890).',
        ];
    }
}