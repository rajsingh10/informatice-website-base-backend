<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('home_sections') && ! Schema::hasColumn('home_sections', 'sectionContent')) {
            Schema::table('home_sections', function (Blueprint $table) {
                $table->json('sectionContent')->nullable()->after('sections');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('home_sections') && Schema::hasColumn('home_sections', 'sectionContent')) {
            Schema::table('home_sections', function (Blueprint $table) {
                $table->dropColumn('sectionContent');
            });
        }
    }
};
