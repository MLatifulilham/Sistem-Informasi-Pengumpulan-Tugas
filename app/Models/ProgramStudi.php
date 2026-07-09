<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_prodi',
        'kode_prodi',
    ];

    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }
}