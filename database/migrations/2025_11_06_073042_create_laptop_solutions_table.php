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
        Schema::create('laptop_solutions', function (Blueprint $table) {
            $table->id();

            // Связь с таблицей laptop_problems
            $table->foreignId('laptop_problem_id')->constrained('laptop_problems')->onDelete('cascade');

            // Название решения
            $table->string('title');

            // Описание решения (опционально)
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laptop_solutions');
    }
};
