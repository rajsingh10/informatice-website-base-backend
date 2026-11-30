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
        if (Schema::hasTable('inquiries')) {
            Schema::table('inquiries', function (Blueprint $table) {
                $table->string('email')->nullable()->change();
                $table->text('message')->nullable()->change();

                if (! Schema::hasColumn('inquiries', 'consultationMode')) {
                    $table->string('consultationMode', 150)->nullable()->after('serviceInterested');
                }
                if (! Schema::hasColumn('inquiries', 'preferredTimeSlot')) {
                    $table->string('preferredTimeSlot', 150)->nullable()->after('consultationMode');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('inquiries')) {
            Schema::table('inquiries', function (Blueprint $table) {
                if (Schema::hasColumn('inquiries', 'preferredTimeSlot')) {
                    $table->dropColumn('preferredTimeSlot');
                }
                if (Schema::hasColumn('inquiries', 'consultationMode')) {
                    $table->dropColumn('consultationMode');
                }
            });
        }
    }
};

