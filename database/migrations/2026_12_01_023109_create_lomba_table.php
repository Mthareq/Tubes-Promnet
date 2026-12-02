<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lomba', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')
                    ->constrained('mahasiswa')
                    ->onDelete('cascade');
            $table->foreignId('dosen_id')
                    ->nullable()
                    ->constrained('dosen')
                    ->onDelete('set null');
            $table->string('nama_kompetisi', 200);
            $table->string('penyelenggara', 150);
            $table->enum('tingkat', ['lokal', 'regional', 'nasional', 'internasional']);
            $table->string('peringkat_juara', 100)->nullable();
            $table->year('tahun');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lomba');
    }
};