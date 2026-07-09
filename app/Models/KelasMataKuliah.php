<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelasMataKuliah extends Model
{
    use HasFactory;

    protected $table = 'kelas_mata_kuliah';

    protected $fillable = [
        'kelas_id',
        'mata_kuliah_id',
        'dosen_id',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function tugas()
{
    return $this->hasMany(Tugas::class);
}
}