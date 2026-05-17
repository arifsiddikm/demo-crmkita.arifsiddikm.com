<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('primary_color', 20)->default('#1e3a5f');
            $table->string('accent_color', 20)->default('#3b82f6');
            $table->string('sidebar_color', 20)->default('#0f2744');
            $table->enum('theme_mode', ['light', 'dark'])->default('light');
            $table->enum('font_size', ['sm', 'md', 'lg'])->default('md');
            $table->boolean('sidebar_collapsed')->default(false);  // ← KOLOM TAMBAHAN
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
