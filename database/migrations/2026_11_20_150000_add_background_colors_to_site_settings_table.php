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
        if (Schema::hasTable('site_settings')) {
            Schema::table('site_settings', function (Blueprint $table) {
                if (! Schema::hasColumn('site_settings', 'primaryBackgroundColor')) {
                    $table->string('primaryBackgroundColor', 50)->nullable()->default('#ffffff')->after('backgroundColor');
                }
                if (! Schema::hasColumn('site_settings', 'secondaryBackgroundColor')) {
                    $table->string('secondaryBackgroundColor', 50)->nullable()->default('#f8fafc')->after('primaryBackgroundColor');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('site_settings')) {
            Schema::table('site_settings', function (Blueprint $table) {
                $columns = ['primaryBackgroundColor', 'secondaryBackgroundColor'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('site_settings', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
