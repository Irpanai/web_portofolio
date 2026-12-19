<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('portfolio_inquiries', 'status')) {
            Schema::table('portfolio_inquiries', function (Blueprint $table) {
                $table->string('status', 32)->default('new')->after('is_read');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('portfolio_inquiries', 'status')) {
            Schema::table('portfolio_inquiries', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }
};
