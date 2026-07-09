<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nim',
        'no_hp',
        'kelas_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    /**
     * Relasi 1:1 ke data ibu.
     */
    public function dataIbu()
    {
        return $this->hasOne(DataIbu::class);
    }

    public function tugas()
{
    return $this->hasMany(Tugas::class);
}
}