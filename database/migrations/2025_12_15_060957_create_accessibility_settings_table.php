<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accessibility_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('font_size', ['normal', 'large', 'extra_large'])->default('normal');
            $table->enum('contrast_mode', ['normal', 'high'])->default('normal');
            $table->boolean('text_to_speech_enabled')->default(false);
            $table->string('language', 10)->default('id');
            $table->decimal('voice_speed', 3, 2)->default(1.0);
            $table->timestamps();

            $table->unique('user_id');
            $table->index(['user_id', 'text_to_speech_enabled']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accessibility_settings');
    }
};
