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
        Schema::create('social_media_connections', function (Blueprint $table) {
            $table->id();
            $table->enum('platform', ['facebook', 'instagram', 'twitter', 'youtube']);
            $table->text('access_token')->nullable();
            $table->string('page_id')->nullable();
            $table->string('username')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamp('last_sync')->nullable();
            $table->timestamps();

            $table->index(['platform', 'is_active']);
            $table->unique(['platform', 'page_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_media_connections');
    }
};
