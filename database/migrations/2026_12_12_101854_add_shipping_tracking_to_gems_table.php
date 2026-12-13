<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gems', function (Blueprint $table) {
            if (!Schema::hasColumn('gems', 'shipping_status')) {
                $table->string('shipping_status', 30)->default('pending_payment')->after('winner_id');
            }
            if (!Schema::hasColumn('gems', 'courier')) {
                $table->string('courier', 60)->nullable()->after('shipping_status');
            }
            if (!Schema::hasColumn('gems', 'tracking_number')) {
                $table->string('tracking_number', 100)->nullable()->after('courier');
            }
            if (!Schema::hasColumn('gems', 'shipped_at')) {
                $table->timestamp('shipped_at')->nullable()->after('tracking_number');
            }
        });
    }

    public function down(): void
    {
        Schema::table('gems', function (Blueprint $table) {
            $table->dropColumn(['shipping_status', 'courier', 'tracking_number', 'shipped_at']);
        });
    }
};