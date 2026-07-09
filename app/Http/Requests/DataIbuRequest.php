<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DataIbuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Hanya mahasiswa yang login yang boleh mengisi data ibunya sendiri
        return auth()->check() && auth()->user()->mahasiswa !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        // Saat update, no_ktp_ibu boleh sama dengan data milik sendiri
        $dataIbuId = $this->route('data_ibu')?->id;

        return [
            'nama_ibu' => ['required', 'string', 'max:255'],

            'no_ktp_ibu' => [
                'required',
                'string',
                'digits:16',
                Rule::unique('data_ibus', 'no_ktp_ibu')->ignore($dataIbuId),
            ],

            'tanggal_lahir_ibu' => ['required', 'date', 'before:today'],

            'agama' => ['required', 'string', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu'],

            'pendidikan_ibu' => ['required', 'string', 'in:Tidak Sekolah,SD,SMP,SMA/SMK,D3,S1,S2,S3'],

            'pekerjaan_ibu' => ['required', 'string', 'max:255'],

            'range_pendapatan' => [
                'required',
                'string',
                'in:< Rp 1.000.000,Rp 1.000.000 - Rp 3.000.000,Rp 3.000.000 - Rp 5.000.000,> Rp 5.000.000',
            ],

            'penghasilan_ibu' => ['nullable', 'numeric', 'min:0'],

            'status_hidup_ibu' => ['required', Rule::in(['hidup', 'meninggal'])],

            'alamat' => ['required', 'string'],

            'no_handphone' => ['required', 'string', 'regex:/^08[0-9]{8,11}$/'],

            'province_code' => ['required', 'string', 'exists:provinces,code'],
            'city_code' => ['required', 'string', 'exists:cities,code'],
            'district_code' => ['required', 'string', 'exists:districts,code'],
            'village_code' => ['required', 'string', 'exists:villages,code'],
        ];
    }

    /**
     * Custom error messages (Bahasa Indonesia).
     */
    public function messages(): array
    {
        return [
            'no_ktp_ibu.digits' => 'No. KTP Ibu harus terdiri dari 16 digit angka.',
            'no_ktp_ibu.unique' => 'No. KTP Ibu sudah terdaftar sebelumnya.',
            'no_handphone.regex' => 'Format No. Handphone tidak valid (contoh: 081234567890).',
            'tanggal_lahir_ibu.before' => 'Tanggal lahir tidak boleh lebih dari hari ini.',
            'province_code.exists' => 'Provinsi yang dipilih tidak valid.',
            'city_code.exists' => 'Kabupaten/Kota yang dipilih tidak valid.',
            'district_code.exists' => 'Kecamatan yang dipilih tidak valid.',
            'village_code.exists' => 'Kelurahan yang dipilih tidak valid.',
        ];
    }
}