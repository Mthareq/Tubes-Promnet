<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('validasi', function (Blueprint $table) {
            $table->id();
            $table->morphs('validatable'); 
            $table->string('file_bukti', 255);
            $table->enum('status_dosen', ['menunggu', 'disetujui', 'revisi', 'tidak_perlu'])->default('menunggu');
            $table->text('catatan_revisi')->nullable();
            $table->unsignedInteger('poin')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('validasi');
    }
};