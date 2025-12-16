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
        Schema::create('ppid_services', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->enum('service_type', ['permohonan_informasi', 'keberatan', 'sengketa']);
            $table->text('description');
            $table->json('required_documents')->nullable();
            $table->string('processing_time')->nullable();
            $table->json('service_flow')->nullable();
            $table->json('contact_info')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['service_type', 'is_active']);
            $table->index('service_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ppid_services');
    }
};
