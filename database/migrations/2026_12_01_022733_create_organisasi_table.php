<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organisasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')
                    ->constrained('mahasiswa')
                    ->onDelete('cascade');
            $table->string('nama_organisasi', 150);
            $table->string('jabatan', 100);
            $table->text('rincian_kontribusi')->nullable();
            $table->string('periode', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organisasi');
    }
};