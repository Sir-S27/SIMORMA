<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->foreignId('id_folder')
                  ->constrained('folder', 'id_folder')
                  ->cascadeOnDelete();
            $table->foreignId('id_lembaga')
                  ->constrained('lembaga', 'id_lembaga')
                  ->cascadeOnDelete();
            $table->foreignId('id_pengguna')
                  ->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnDelete();
            $table->foreignId('id_verifikator')
                  ->nullable()
                  ->constrained('pengguna', 'id_pengguna')
                  ->nullOnDelete();
            $table->string('nama_pengunggah', 100);
            $table->string('nama_file_asli', 255);
            $table->string('nama_file_server', 255);
            $table->string('jenis_file', 10);
            $table->integer('ukuran_file');
            $table->enum('status_unggah', ['sudah_masuk', 'terlambat']);
            $table->enum('status_verifikasi', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->text('catatan_verifikasi')->nullable();
            $table->dateTime('tanggal_verifikasi')->nullable();
            $table->dateTime('tanggal_unggah_pertama');
            $table->timestamps();
            $table->softDeletes('dihapus_pada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};