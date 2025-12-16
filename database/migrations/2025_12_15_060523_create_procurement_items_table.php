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
        Schema::create('procurement_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('procurement_category', ['barang', 'jasa', 'konstruksi', 'konsultansi']);
            $table->year('year');
            $table->decimal('budget_amount', 15, 2);
            $table->decimal('realization_amount', 15, 2)->nullable();
            $table->string('pdf_file_path')->nullable();
            $table->enum('status', ['planning', 'announced', 'ongoing', 'completed', 'cancelled'])->default('planning');
            $table->date('announcement_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['procurement_category', 'year']);
            $table->index(['status', 'announcement_date']);
            $table->index('year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procurement_items');
    }
};
