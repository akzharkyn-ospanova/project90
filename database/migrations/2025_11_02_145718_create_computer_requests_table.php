<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('computer_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('computer_id');     // устройство (из computers)
            $table->unsignedBigInteger('problem_id');      // поломка (из computer_problems)
            $table->unsignedBigInteger('solution_id')->nullable(); // решение (из computer_solutions)
            // 0 - Открыто, 1 - В работе, 2 - Закрыто, 3 - Отменено
            $table->tinyInteger('status')->default(0);
            $table->timestamp('expires_at')->nullable();   // дедлайн (+2 часа при создании)
            $table->timestamps();

            $table->foreign('computer_id')->references('id')->on('computers')->cascadeOnDelete();
            $table->foreign('problem_id')->references('id')->on('computer_problems')->cascadeOnDelete();
            $table->foreign('solution_id')->references('id')->on('computer_solutions')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('computer_requests');
    }
};
