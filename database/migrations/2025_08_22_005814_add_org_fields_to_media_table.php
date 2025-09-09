<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->string('naungan_pt')->nullable()->after('logo_media');
            $table->string('direktur')->nullable()->after('naungan_pt');
            $table->date('mou_start')->nullable()->after('direktur');
            $table->date('mou_end')->nullable()->after('mou_start');
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropColumn(['naungan_pt','direktur','mou_start','mou_end']);
        });
    }
};

