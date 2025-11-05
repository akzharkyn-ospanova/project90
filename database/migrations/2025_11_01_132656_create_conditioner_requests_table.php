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
        Schema::create('conditioner_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('conditioner_id')->constrained('conditioners')->onDelete('cascade');
        $table->foreignId('problem_id')->constrained('conditioner_problems')->onDelete('cascade');
        $table->foreignId('solution_id')->nullable()->constrained('conditioner_solutions')->onDelete('cascade');
        $table->tinyInteger('status')->default(0)
                ->comment('0 - OPEN, 1 - IN_WORK, 2 - CLOSE, 3 - CANCEL');
        $table->timestamps();
        $table->timestamp('expires_at')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conditioner_requests');
    }
};
