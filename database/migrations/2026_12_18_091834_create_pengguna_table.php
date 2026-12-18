<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->id('id_pengguna');
            $table->foreignId('id_lembaga')
                  ->nullable()
                  ->constrained('lembaga', 'id_lembaga')
                  ->nullOnDelete();
            $table->string('nama_pengguna', 100);
            $table->string('email', 100)->unique();
            $table->string('password_hash', 255);
            $table->enum('peran', ['admin', 'ormawa', 'bem', 'dpm', 'pembina', 'kemahasiswaan']);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
            $table->softDeletes('dihapus_pada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};