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
        Schema::create('printer_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('problem_id')->constrained('printer_problems')->cascadeOnDelete();
            $table->foreignId('solution_id')->nullable()->constrained('printer_solutions');
            $table->tinyInteger('status')->default(0); 
            $table->timestamp('expires_at'); 
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('printer_requests');
    }
};
