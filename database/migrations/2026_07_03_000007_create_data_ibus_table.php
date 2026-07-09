<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_ibus', function (Blueprint $table) {
            $table->id();

            // Relasi 1:1 ke mahasiswa
            $table->foreignId('mahasiswa_id')
                ->unique()
                ->constrained('mahasiswas')
                ->onDelete('cascade');

            // Data diri ibu
            $table->string('nama_ibu');
            $table->string('no_ktp_ibu', 16)->unique();
            $table->date('tanggal_lahir_ibu');
            $table->string('agama');
            $table->string('pendidikan_ibu');
            $table->string('pekerjaan_ibu');

            // Ekonomi
            $table->string('range_pendapatan');
            $table->decimal('penghasilan_ibu', 15, 2)->nullable();

            // Status hidup: hidup / meninggal
            $table->enum('status_hidup_ibu', ['hidup', 'meninggal'])->default('hidup');

            // Alamat & kontak
            $table->text('alamat');
            $table->string('no_handphone', 20);

            // Wilayah dari package laravolt/indonesia.
            // TIDAK pakai foreign key constraint fisik (menghindari isu collation
            // antar package berbeda / MariaDB), cukup index untuk performa.
            // Validasi keberadaan datanya dilakukan di FormRequest (exists:provinces,code, dst).
            $table->char('province_code', 2)->index();
            $table->char('city_code', 4)->index();
            $table->char('district_code', 7)->index();
            $table->char('village_code', 10)->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_ibus');
    }
};