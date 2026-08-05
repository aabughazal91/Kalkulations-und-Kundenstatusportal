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
        Schema::create('chatbot_quotes', function (Blueprint $table) {
           $table->id();
            $table->string('quote_number')->unique(); // For reference in the PDF [cite: 7]
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Link customer
            $table->json('answers'); // Choice details
            $table->decimal('total_estimate', 10, 2); // Increase scale/precision to 10 as precaution
            $table->string('status')->default('pending'); // For admin request management [cite: 10]
            $table->string('pdf_path')->nullable(); // Store generated file path [cite: 7]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_quotes');
    }
};
