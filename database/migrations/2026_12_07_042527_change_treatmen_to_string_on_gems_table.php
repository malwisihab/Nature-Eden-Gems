<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gems', function (Blueprint $table) {
            $table->string('treatment', 120)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('gems', function (Blueprint $table) {
            $table->string('treatment', 120)->nullable(false)->change();
        });
    }
};