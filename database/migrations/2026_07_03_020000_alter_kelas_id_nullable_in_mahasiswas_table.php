<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            // Hapus FK lama dulu supaya bisa diubah jadi nullable
            $table->dropForeign(['kelas_id']);
        });

        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->foreignId('kelas_id')
                ->nullable()
                ->change();

            $table->foreign('kelas_id')
                ->references('id')->on('kelas')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
        });

        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->foreignId('kelas_id')
                ->nullable(false)
                ->change();

            $table->foreign('kelas_id')
                ->references('id')->on('kelas')
                ->onDelete('restrict');
        });
    }
};
