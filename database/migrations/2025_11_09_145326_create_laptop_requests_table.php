<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up(): void
    {
        Schema::create('laptop_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laptop_id')->constrained('laptops')->onDelete('cascade');
            $table->foreignId('problem_id')->constrained('laptop_problems')->onDelete('cascade');
            $table->foreignId('solution_id')->nullable()->constrained('laptop_solutions')->onDelete('set null');
            $table->tinyInteger('status')->default(0); // 0=новая, 1=в работе, 2=закрыта, 3=отменена
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('laptop_requests');
    }
};

