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
    Schema::create('solution_conditioners', function (Blueprint $table) {
        $table->id();
        $table->foreignId('problem_id')->constrained('problem_conditioners')->onDelete('cascade');
        $table->string('title', 50);
        $table->boolean('is_deleted')->default(false);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solution_conditioners');
    }
};
