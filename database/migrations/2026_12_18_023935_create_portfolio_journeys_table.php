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
        Schema::create('portfolio_journeys', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('num')->default(1);
            $table->string('side')->default('right');
            $table->string('year')->nullable();
            $table->string('tag_en')->nullable();
            $table->string('tag_id')->nullable();
            $table->string('title_en');
            $table->string('title_id')->nullable();
            $table->text('desc_en')->nullable();
            $table->text('desc_id')->nullable();
            $table->string('badge_en')->nullable();
            $table->string('badge_id')->nullable();
            $table->string('meta_en')->nullable();
            $table->string('meta_id')->nullable();
            $table->string('callout_en')->nullable();
            $table->string('callout_id')->nullable();
            $table->text('icon')->nullable();
            $table->text('image')->nullable();
            $table->string('link')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('portfolio_journeys');
    }
};
