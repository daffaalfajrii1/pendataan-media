<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->enum('terverifikasi_dewan_redaksi', ['Ya', 'Tidak'])->default('Tidak')->change();
            $table->enum('pimpinan_media_tersertifikasi', ['Ya', 'Tidak'])->default('Tidak')->change();
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->string('terverifikasi_dewan_redaksi')->change();
            $table->string('pimpinan_media_tersertifikasi')->change();
        });
    }
};
