<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->foreignId('id_pengguna')
                  ->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnDelete();
            $table->foreignId('id_pengumuman')
                  ->nullable()
                  ->constrained('pengumuman', 'id_pengumuman')
                  ->nullOnDelete();
            $table->string('judul', 150);
            $table->text('isi');
            $table->boolean('sudah_dibaca')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};