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
        Schema::create('information_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number')->unique();
            $table->string('requester_name');
            $table->string('requester_email');
            $table->string('requester_phone', 20);
            $table->string('identity_number', 50);
            $table->text('address');
            $table->longText('information_needed');
            $table->text('purpose');
            $table->enum('delivery_method', ['email', 'hard_copy', 'online_view']);
            $table->enum('status', ['pending', 'processing', 'approved', 'rejected', 'completed'])->default('pending');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->text('response')->nullable();
            $table->string('response_file_path')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index('request_number');
            $table->index(['status', 'submitted_at']);
            $table->index('assigned_to');
            $table->index('requester_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('information_requests');
    }
};
