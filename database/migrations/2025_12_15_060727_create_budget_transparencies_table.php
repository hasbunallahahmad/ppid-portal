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
        Schema::create('budget_transparencies', function (Blueprint $table) {
            $table->id();
            $table->year('fiscal_year');
            $table->enum('budget_type', ['murni', 'pergeseran', 'perubahan']);
            $table->string('program_name');
            $table->string('activity_name');
            $table->string('budget_code');
            $table->foreignId('budget_category_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('allocation_amount', 20, 2);
            $table->decimal('realization_amount', 20, 2)->default(0);
            $table->decimal('percentage', 5, 2)->default(0);
            $table->enum('quarter', [1, 2, 3, 4])->nullable();
            $table->enum('month', [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12])->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['fiscal_year', 'budget_type']);
            $table->index(['program_name', 'activity_name']);
            $table->index(['quarter', 'month']);
            $table->index('budget_category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_transparencies');
    }
};
