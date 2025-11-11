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
        Schema::create('laptop_problems', function (Blueprint $table) {
            $table->id();

            // Связь с ноутбуком (может быть null, если проблема общая)
            $table->foreignId('laptop_id')->nullable()->constrained('laptops')->onDelete('cascade');

            // Название и описание проблемы
            $table->string('title');
            $table->text('description')->nullable();

            // Статус (активна или решена)
            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laptop_problems');
    }
};
