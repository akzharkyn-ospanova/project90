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
   Schema::create('conditioners', function (Blueprint $table) {
    $table->id();
    $table->boolean('status')->default(1);
    $table->string('system_id', 100);
    $table->string('address', 255);
    $table->string('serial_number', 100);
    $table->timestamps();
});

}

/**
 * Reverse the migrations.
 */
public function down(): void
{
    Schema::dropIfExists('conditioners');
}
};