<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->mahasiswa !== null;
    }

    public function rules(): array
    {
        // Saat update, file boleh tidak diupload ulang (pakai file lama)
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

        return [
            'kelas_mata_kuliah_id' => ['required', 'exists:kelas_mata_kuliah,id'],
            'judul_project' => ['required', 'string', 'max:255'],

            'file_database' => [
                $isUpdate ? 'nullable' : 'required',
                'file',
                'mimes:sql',
                'max:25600', // 25MB dalam KB
            ],

            'file_laporan' => [
                $isUpdate ? 'nullable' : 'required',
                'file',
                'mimes:doc,docx',
                'max:25600',
            ],

            'link_gdrive' => ['nullable', 'url', 'starts_with:https://drive.google.com'],
            'link_github' => ['nullable', 'url', 'starts_with:https://github.com'],
            'link_youtube' => ['nullable', 'url', 'regex:/^https:\/\/(www\.)?(youtube\.com|youtu\.be)\//'],
        ];
    }

    public function messages(): array
    {
        return [
            'file_database.mimes' => 'File database harus berformat .sql.',
            'file_database.max' => 'Ukuran file database maksimal 25MB.',
            'file_laporan.mimes' => 'File laporan harus berformat .doc atau .docx.',
            'file_laporan.max' => 'Ukuran file laporan maksimal 25MB.',
            'link_gdrive.starts_with' => 'Link Google Drive tidak valid.',
            'link_github.starts_with' => 'Link GitHub tidak valid.',
            'link_youtube.regex' => 'Link YouTube tidak valid.',
        ];
    }
}