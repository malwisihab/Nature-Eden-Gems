<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gems', function (Blueprint $table) {
            if (!Schema::hasColumn('gems', 'dimensions')) {
                $table->string('dimensions')->nullable()->after('carat');
            }
            if (!Schema::hasColumn('gems', 'origin')) {
                $table->string('origin')->nullable()->after('dimensions');
            }
            if (!Schema::hasColumn('gems', 'gallery_images')) {
                $table->text('gallery_images')->nullable()->after('image_url');
            }
            if (!Schema::hasColumn('gems', 'video_url')) {
                $table->string('video_url')->nullable()->after('gallery_images');
            }

            // Widen treatment from restrictive enum to string so all config/gems.php treatments are supported.
            $table->string('treatment', 60)->default('natural')->change();
        });
    }

    public function down(): void
    {
        Schema::table('gems', function (Blueprint $table) {
            $dropCols = array_values(array_filter([
                Schema::hasColumn('gems', 'dimensions') ? 'dimensions' : null,
                Schema::hasColumn('gems', 'origin') ? 'origin' : null,
                Schema::hasColumn('gems', 'gallery_images') ? 'gallery_images' : null,
                Schema::hasColumn('gems', 'video_url') ? 'video_url' : null,
            ]));

            if (!empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }
};
