<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('folder_tujuan', function (Blueprint $table) {
            $table->id('id_folder_tujuan');
            $table->foreignId('id_folder')
                  ->constrained('folder', 'id_folder')
                  ->cascadeOnDelete();
            $table->foreignId('id_lembaga')
                  ->constrained('lembaga', 'id_lembaga')
                  ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['id_folder', 'id_lembaga']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('folder_tujuan');
    }
};