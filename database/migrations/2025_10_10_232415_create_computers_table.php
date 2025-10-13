<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('computers', function (Blueprint $table) {
            $table->id();
            $table->boolean('status')->default(1);    // 1 = Active, 0 = Inactive
            $table->string('system_id', 8);           // ровно 8 
            $table->string('address', 255);
            $table->string('serial_number', 10);      // ровно 10 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('computers');
    }
};
