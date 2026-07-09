<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas_mata_kuliah', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->onDelete('cascade');

            $table->foreignId('mata_kuliah_id')
                ->constrained('mata_kuliahs')
                ->onDelete('cascade');

            $table->foreignId('dosen_id')
                ->constrained('dosens')
                ->onDelete('restrict');

            $table->timestamps();

            // Satu mata kuliah hanya boleh muncul sekali per kelas
            $table->unique(['kelas_id', 'mata_kuliah_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas_mata_kuliah');
    }
};