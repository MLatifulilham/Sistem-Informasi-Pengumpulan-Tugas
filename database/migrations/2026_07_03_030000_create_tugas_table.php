<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mahasiswa_id')
                ->constrained('mahasiswas')
                ->onDelete('cascade');

            $table->foreignId('kelas_mata_kuliah_id')
                ->constrained('kelas_mata_kuliah')
                ->onDelete('cascade');

            $table->string('judul_project');

            // Path file di storage, bukan isi filenya
            $table->string('file_database')->nullable();   // .sql
            $table->string('file_laporan')->nullable();    // .doc/.docx

            $table->string('link_gdrive')->nullable();
            $table->string('link_github')->nullable();
            $table->string('link_youtube')->nullable();

            $table->enum('status', ['submitted', 'revisi', 'diterima'])->default('submitted');

            $table->timestamps();

            // Satu mahasiswa hanya boleh punya 1 tugas per mata kuliah/kelas
            $table->unique(['mahasiswa_id', 'kelas_mata_kuliah_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
