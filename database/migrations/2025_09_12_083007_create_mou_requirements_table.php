<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mou_requirements', function (Blueprint $table) {
            $table->id();
            $table->string('title');                 // Judul file/syarat
            $table->text('description')->nullable(); // Deskripsi singkat (opsional)
            $table->string('file_path');             // path di storage (disk: public)
            $table->string('file_name');             // nama asli file
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mou_requirements');
    }
};
