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
        if (! Schema::hasTable('hero_slides')) {
            return;
        }

        Schema::table('hero_slides', function (Blueprint $table) {
            if (! Schema::hasColumn('hero_slides', 'ratingText')) {
                $table->string('ratingText', 255)->nullable()->after('imageAlt');
            }
            if (! Schema::hasColumn('hero_slides', 'content')) {
                $table->json('content')->nullable()->after('ratingText');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('hero_slides')) {
            return;
        }

        Schema::table('hero_slides', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['ratingText', 'content'],
                fn (string $col) => Schema::hasColumn('hero_slides', $col)
            ));
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
