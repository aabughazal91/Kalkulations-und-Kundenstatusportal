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
        Schema::create('clickup_mappings', function (Blueprint $table) {
            $table->id();
            // Link local inquiry/project
            $table->foreignId('inquiry_id')->constrained()->onDelete('cascade'); 
            
            // ClickUp data (stored as text because it comes from external API)
            $table->string('clickup_task_id')->unique(); // Unique identifier of the task in ClickUp [cite: 9]
            $table->string('clickup_status_name')->nullable(); // Current status (e.g., "In Progress") [cite: 39]
            
            // Sync and control data
            $table->timestamp('last_synced_at')->nullable(); // Time of last successful update from the API [cite: 21]
            $table->json('raw_api_response')->nullable(); // Optional: to store the last JSON response for Debugging purposes [cite: 32]
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clickup_mappings');
    }
};
