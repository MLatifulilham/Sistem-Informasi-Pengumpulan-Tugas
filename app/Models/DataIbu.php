<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\Village;

class DataIbu extends Model
{
    use HasFactory;

    protected $table = 'data_ibus';

    protected $fillable = [
        'mahasiswa_id',
        'nama_ibu',
        'no_ktp_ibu',
        'tanggal_lahir_ibu',
        'agama',
        'pendidikan_ibu',
        'pekerjaan_ibu',
        'range_pendapatan',
        'penghasilan_ibu',
        'status_hidup_ibu',
        'alamat',
        'no_handphone',
        'province_code',
        'city_code',
        'district_code',
        'village_code',
    ];

    protected $casts = [
        'tanggal_lahir_ibu' => 'date',
        'penghasilan_ibu' => 'decimal:2',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    /**
     * Relasi wilayah dari package laravolt/indonesia.
     * Package ini pakai kolom "code" sebagai kunci relasi, bukan "id".
     */
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_code', 'code');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_code', 'code');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_code', 'code');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'village_code', 'code');
    }
}