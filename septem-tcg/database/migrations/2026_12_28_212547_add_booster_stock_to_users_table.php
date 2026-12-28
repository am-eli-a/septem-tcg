<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('booster_stock')->default(0);
            $table->timestamp('booster_stock_at')->nullable();
        });

        DB::table('users')
            ->whereIn('role', ['member', 'validator', 'dev'])
            ->update(['booster_stock' => 1, 'booster_stock_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['booster_stock', 'booster_stock_at']);
        });
    }
};
