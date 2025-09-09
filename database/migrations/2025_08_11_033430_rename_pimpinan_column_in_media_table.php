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
        $table->renameColumn('pimpinan_media_tersrtifikasi', 'pimpinan_media_tersertifikasi');
    });
}

public function down()
{
    Schema::table('media', function (Blueprint $table) {
        $table->renameColumn('pimpinan_media_tersertifikasi', 'pimpinan_media_tersrtifikasi');
    });
}

};
