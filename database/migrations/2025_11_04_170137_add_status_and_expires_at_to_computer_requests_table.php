<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('computer_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('computer_requests', 'status')) {
                $table->tinyInteger('status')->default(0)->after('solution_id');
            }
            if (!Schema::hasColumn('computer_requests', 'expires_at')) {
                $table->timestamp('expires_at')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('computer_requests', function (Blueprint $table) {
            if (Schema::hasColumn('computer_requests', 'expires_at')) {
                $table->dropColumn('expires_at');
            }
            if (Schema::hasColumn('computer_requests', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
