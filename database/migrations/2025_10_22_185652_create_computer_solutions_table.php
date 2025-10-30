<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('computer_solutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('problem_id')->constrained('computer_problems')->onDelete('cascade');
            $table->string('title', 50);
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('computer_solutions');
    }
};
