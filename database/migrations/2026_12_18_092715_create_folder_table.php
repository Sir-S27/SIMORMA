<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('folder', function (Blueprint $table) {
            $table->id('id_folder');
            $table->foreignId('id_pembuat')
                  ->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnDelete();
            $table->string('nama_folder', 100);
            $table->enum('jenis_berkas', ['bulanan', 'presentasi', 'lpj', 'proposal', 'lainnya']);
            $table->string('periode', 20);
            $table->date('tanggal_mulai')->nullable();
            $table->date('batas_pengumpulan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('folder');
    }
};