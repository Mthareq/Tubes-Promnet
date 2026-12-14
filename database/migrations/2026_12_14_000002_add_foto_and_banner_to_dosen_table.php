<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->string('foto_profil', 255)->nullable()->after('jabatan');
            $table->string('banner_profil', 255)->nullable()->after('foto_profil');
        });
    }

    public function down(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->dropColumn(['foto_profil', 'banner_profil']);
        });
    }
};
