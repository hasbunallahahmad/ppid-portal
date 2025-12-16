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
        Schema::create('accessibility_content', function (Blueprint $table) {
            $table->id();
            $table->string('content_type'); // 'ppid_post', 'news', 'page', etc.
            $table->unsignedBigInteger('content_id');
            $table->string('audio_file_path')->nullable();
            $table->longText('transcript')->nullable();
            $table->timestamps();

            $table->index(['content_type', 'content_id']);
            $table->unique(['content_type', 'content_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accessibility_content');
    }
};
