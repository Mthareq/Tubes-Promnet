<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')
                    ->unique()
                    ->constrained('pengguna')
                    ->onDelete('cascade');
            $table->string('nim', 20)->unique();
            $table->string('nama', 100);
            $table->year('angkatan');
            $table->string('bio_headline', 255)->nullable();
            $table->json('daftar_keahlian')->nullable();
            $table->string('kontak', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};