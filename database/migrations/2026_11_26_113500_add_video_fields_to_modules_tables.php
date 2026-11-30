<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['services', 'blogs', 'events', 'testimonials'];

        foreach ($tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (! Schema::hasColumn($tableName, 'video')) {
                    $table->string('video', 1024)->nullable();
                }
                if (! Schema::hasColumn($tableName, 'videoUrl')) {
                    $table->string('videoUrl', 1024)->nullable();
                }
                if (! Schema::hasColumn($tableName, 'videoPoster')) {
                    $table->string('videoPoster', 1024)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        $tables = ['services', 'blogs', 'events'];

        foreach ($tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                $cols = array_values(array_filter(
                    ['video', 'videoUrl', 'videoPoster'],
                    fn ($col) => Schema::hasColumn($tableName, $col)
                ));
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('testimonials') && Schema::hasColumn('testimonials', 'videoPoster')) {
            Schema::table('testimonials', function (Blueprint $table) {
                $table->dropColumn('videoPoster');
            });
        }
    }
};
