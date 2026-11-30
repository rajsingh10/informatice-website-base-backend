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
        if (Schema::hasTable('testimonials') && ! Schema::hasColumn('testimonials', 'video')) {
            Schema::table('testimonials', function (Blueprint $table) {
                $table->text('video')->nullable()->after('videoUrl');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('testimonials') && Schema::hasColumn('testimonials', 'video')) {
            Schema::table('testimonials', function (Blueprint $table) {
                $table->dropColumn('video');
            });
        }
    }
};
