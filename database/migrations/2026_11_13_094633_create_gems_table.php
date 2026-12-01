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
       Schema::create('gems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('store_name')->default('Gems Official'); // Contoh: AJ Gems
            $table->string('title'); // Contoh: AIGS Certified 1.27 Ct Natural Afghan Pigeon Blood Ruby No Heat
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->decimal('carat', 8, 2); // 1.27 ct
            $table->string('dimension')->nullable(); 
            $table->enum('item_type', ['loose', 'ring'])->default('loose');
            $table->string('ring_material')->nullable(); // Perak 925, Alpaka, Super, Titanium
            $table->string('ring_size')->nullable(); // Size 16, 17, 18, 19, 20
            $table->boolean('is_free_resize')->default(false);
            $table->enum('treatment', ['non_oil', 'oil', 'no_heat', 'heated','natural'])->default('natural');
            $table->string('certificate')->nullable(); // AIGS, Bellerophon

            $table->decimal('start_price', 12, 2)->default(1.00); // Lelang mulai $1
            $table->decimal('current_bid', 12, 2)->default(1.00);
            $table->unsignedBigInteger('bid_increment')->default(25000);
            $table->decimal('buy_now_price', 12, 2)->nullable();
            $table->string('image_url');
            $table->dateTime('end_time'); // Waktu lelang berakhir
            $table->boolean('is_showcase')->default(false); // Item unggulan di atas
            $table->boolean('is_premium')->default(false); // Badge Premium
            $table->enum('type', ['auction', 'buy_it_now'])->default('auction');
            $table->timestamps();
        });
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gems');
    }
};
