<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'mahasiswa_id',
        'kelas_mata_kuliah_id',
        'judul_project',
        'file_database',
        'file_laporan',
        'link_gdrive',
        'link_github',
        'link_youtube',
        'status',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function kelasMataKuliah()
    {
        return $this->belongsTo(KelasMataKuliah::class);
    }
}
