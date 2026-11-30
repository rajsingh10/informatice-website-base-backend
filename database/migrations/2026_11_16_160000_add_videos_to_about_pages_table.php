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
        if (Schema::hasTable('about_pages')) {
            Schema::table('about_pages', function (Blueprint $table) {
                if (! Schema::hasColumn('about_pages', 'storyVideo')) {
                    $table->text('storyVideo')->nullable()->after('storyImageAlt');
                }
                if (! Schema::hasColumn('about_pages', 'storyVideoPoster')) {
                    $table->string('storyVideoPoster', 1024)->nullable()->after('storyVideo');
                }
                if (! Schema::hasColumn('about_pages', 'whyChooseUsVideo')) {
                    $table->text('whyChooseUsVideo')->nullable()->after('differentiatorsImages');
                }
                if (! Schema::hasColumn('about_pages', 'whyChooseUsVideoPoster')) {
                    $table->string('whyChooseUsVideoPoster', 1024)->nullable()->after('whyChooseUsVideo');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('about_pages')) {
            Schema::table('about_pages', function (Blueprint $table) {
                $columns = ['storyVideo', 'storyVideoPoster', 'whyChooseUsVideo', 'whyChooseUsVideoPoster'];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('about_pages', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};

