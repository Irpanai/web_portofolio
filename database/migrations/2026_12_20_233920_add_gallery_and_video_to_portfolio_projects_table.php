<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            if (! Schema::hasColumn('portfolio_projects', 'gallery_images')) {
                $table->longText('gallery_images')->nullable()->after('image');
            }
            if (! Schema::hasColumn('portfolio_projects', 'demo_video_url')) {
                $table->string('demo_video_url', 500)->nullable()->after('link');
            }
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_projects', function (Blueprint $table) {
            $drops = [];
            if (Schema::hasColumn('portfolio_projects', 'gallery_images')) {
                $drops[] = 'gallery_images';
            }
            if (Schema::hasColumn('portfolio_projects', 'demo_video_url')) {
                $drops[] = 'demo_video_url';
            }
            if (! empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};
