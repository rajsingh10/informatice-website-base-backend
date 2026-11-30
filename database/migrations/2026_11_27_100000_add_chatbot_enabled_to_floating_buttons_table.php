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
        if (Schema::hasTable('floating_buttons') && ! Schema::hasColumn('floating_buttons', 'chatbotEnabled')) {
            Schema::table('floating_buttons', function (Blueprint $table) {
                $table->boolean('chatbotEnabled')->default(true)->after('enabled');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('floating_buttons') && Schema::hasColumn('floating_buttons', 'chatbotEnabled')) {
            Schema::table('floating_buttons', function (Blueprint $table) {
                $table->dropColumn('chatbotEnabled');
            });
        }
    }
};
