<?php

// database/migrations/2025_09_12_000000_create_site_settings_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero1')->nullable(); // path storage
            $table->string('hero2')->nullable();
            $table->string('hero3')->nullable();
            $table->string('wa_number')->nullable();           // 628xxxx
            $table->integer('carousel_autoplay_ms')->default(5000);
            $table->string('hero_title')->nullable();          // opsional
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('site_settings');
    }
};
