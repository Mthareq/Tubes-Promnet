<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dosen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')
                    ->unique()
                    ->constrained('pengguna')
                    ->onDelete('cascade');
            $table->string('nip', 30)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('no_telepon', 20)->nullable();
            $table->string('jabatan', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dosen');
    }
};