<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id('id_pengumuman');
            $table->foreignId('id_pengirim')
                  ->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnDelete();
            $table->foreignId('id_proker')
                  ->nullable()
                  ->constrained('proker', 'id_proker')
                  ->nullOnDelete();
            $table->foreignId('id_folder')
                  ->nullable()
                  ->constrained('folder', 'id_folder')
                  ->nullOnDelete();
            $table->enum('jenis_pengumuman', ['umum', 'pengingat', 'teguran_proker']);
            $table->string('judul', 150);
            $table->text('isi');
            $table->dateTime('tanggal_kirim');
            $table->boolean('kirim_email')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};