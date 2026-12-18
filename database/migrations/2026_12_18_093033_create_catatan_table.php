<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan', function (Blueprint $table) {
            $table->id('id_catatan');
            $table->foreignId('id_pengguna')
                  ->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnDelete();
            $table->foreignId('id_laporan')
                  ->nullable()
                  ->constrained('laporan', 'id_laporan')
                  ->cascadeOnDelete();
            $table->foreignId('id_proker')
                  ->nullable()
                  ->constrained('proker', 'id_proker')
                  ->cascadeOnDelete();
            $table->text('isi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan');
    }
};