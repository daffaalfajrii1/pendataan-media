<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('media', function (Blueprint $table) {
        $table->string('slug')->unique()->after('nama');
        $table->string('terverifikasi_dewan_redaksi')->nullable();
        $table->string('nama_pimpinan_media')->nullable();
        $table->string('pimpinan_media_tersrtifikasi')->nullable();
        $table->string('nama_wartawan')->nullable();
        $table->string('sertifikat_pdf')->nullable();
        $table->string('alamat_media')->nullable();
        $table->string('link_media')->nullable();
        $table->string('logo_media')->nullable();
    });
}

};
