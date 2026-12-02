<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')
                    ->constrained('mahasiswa')
                    ->onDelete('cascade');
            $table->foreignId('dosen_id')
                    ->nullable()
                    ->constrained('dosen')
                    ->onDelete('set null');
            $table->string('judul_proyek', 200);
            $table->enum('jenis', ['penelitian', 'pengabdian', 'mandiri']);
            $table->string('peran', 100);
            $table->text('deskripsi')->nullable();
            $table->string('durasi', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyek');
    }
};