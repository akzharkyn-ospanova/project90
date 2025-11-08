<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phone_request', function (Blueprint $table) {
            $table->id();
            $table->foreignId('phone_id')->constrained('phones')->onDelete('cascade');
            $table->foreignId('problem_id')->constrained('phone_problems')->onDelete('cascade');
            $table->foreignId('solution_id')->nullable()->constrained('phone_solutions')->onDelete('set null');
            $table->tinyInteger('status')->default(0);
            $table->timestamp('expires_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phone_request');
    }
};
