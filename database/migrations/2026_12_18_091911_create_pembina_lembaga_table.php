<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembina_lembaga', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pengguna')
                  ->constrained('pengguna', 'id_pengguna')
                  ->cascadeOnDelete();
            $table->foreignId('id_lembaga')
                  ->constrained('lembaga', 'id_lembaga')
                  ->cascadeOnDelete();
            $table->timestamps();

            // Mencegah duplikasi relasi pembina & lembaga yang sama
            $table->unique(['id_pengguna', 'id_lembaga']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembina_lembaga');
    }
};