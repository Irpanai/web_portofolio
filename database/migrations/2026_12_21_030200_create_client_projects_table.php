<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_projects', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 40)->unique();
            $table->string('client_name', 120);
            $table->string('project_title', 180);
            $table->string('status', 40)->default('in_progress');
            $table->unsignedTinyInteger('progress')->default(0);
            $table->string('current_phase', 120)->nullable();
            $table->longText('milestones_json')->nullable();
            $table->text('notes')->nullable();
            $table->string('eta_date', 40)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_projects');
    }
};
