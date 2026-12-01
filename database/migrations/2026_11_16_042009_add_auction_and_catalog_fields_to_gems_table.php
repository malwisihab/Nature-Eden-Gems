<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gems', function (Blueprint $table) {
            if (!Schema::hasColumn('gems', 'silver_purity')) {
                $table->string('silver_purity')->nullable();
            }
            if (!Schema::hasColumn('gems', 'side_stone')) {
                $table->string('side_stone')->nullable();
            }
            if (!Schema::hasColumn('gems', 'open_bid')) {
                $table->unsignedBigInteger('open_bid')->default(1000000);
            }
            if (!Schema::hasColumn('gems', 'bid_increments')) {
                $table->json('bid_increments')->nullable();
            }
            if (!Schema::hasColumn('gems', 'buy_now_price')) {
                $table->unsignedBigInteger('buy_now_price')->nullable();
            }
            if (!Schema::hasColumn('gems', 'winner_id')) {
                $table->unsignedBigInteger('winner_id')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('gems', function (Blueprint $table) {
            $table->dropColumn([
                'silver_purity', 'side_stone', 'open_bid',
                'bid_increments', 'buy_now_price', 'winner_id',
            ]);
        });
    }
};