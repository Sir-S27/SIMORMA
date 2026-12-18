<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proker', function (Blueprint $table) {
            $table->id('id_proker');
            $table->foreignId('id_lembaga')
                  ->constrained('lembaga', 'id_lembaga')
                  ->cascadeOnDelete();
            $table->string('judul_proker', 150);
            $table->text('deskripsi')->nullable();
            $table->date('tanggal_pelaksanaan');
            $table->decimal('anggaran', 15, 2)->nullable();
            $table->string('penanggung_jawab', 100);
            $table->integer('jumlah_peserta')->nullable();
            $table->enum('status', ['draft', 'berjalan', 'menunggu', 'macet', 'selesai'])->default('draft');
            $table->unsignedTinyInteger('persentase')->default(0);
            $table->timestamps();
            $table->softDeletes('dihapus_pada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proker');
    }
};