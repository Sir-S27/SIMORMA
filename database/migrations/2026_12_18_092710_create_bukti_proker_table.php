<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukti_proker', function (Blueprint $table) {
            $table->id('id_bukti');
            $table->foreignId('id_proker')
                  ->constrained('proker', 'id_proker')
                  ->cascadeOnDelete();
            $table->foreignId('id_verifikator')
                  ->nullable()
                  ->constrained('pengguna', 'id_pengguna')
                  ->nullOnDelete();
            $table->enum('jenis_bukti', ['foto', 'daftar_hadir', 'nota_keuangan', 'lainnya']);
            $table->boolean('wajib')->default(true);
            $table->string('nama_file_asli', 255);
            $table->string('nama_file_server', 255);
            $table->dateTime('waktu_unggah');
            $table->enum('status_verifikasi', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->text('catatan_verifikasi')->nullable();
            $table->dateTime('tanggal_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_proker');
    }
};