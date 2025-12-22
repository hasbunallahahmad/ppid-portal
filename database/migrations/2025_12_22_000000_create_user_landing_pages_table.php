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
    Schema::create('user_landing_pages', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained()->onDelete('cascade');
      $table->string('title');
      $table->string('slug')->unique();
      $table->text('description')->nullable();
      $table->string('logo')->nullable();
      $table->string('banner_image')->nullable();
      $table->boolean('is_published')->default(false);
      $table->string('meta_title')->nullable();
      $table->text('meta_description')->nullable();
      $table->string('meta_keywords')->nullable();
      $table->timestamps();

      $table->index('user_id');
      $table->index('slug');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('user_landing_pages');
  }
};
