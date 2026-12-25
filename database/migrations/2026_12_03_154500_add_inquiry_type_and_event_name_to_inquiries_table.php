<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('inquiries')) {
            return;
        }

        Schema::table('inquiries', function (Blueprint $table) {
            if (! Schema::hasColumn('inquiries', 'inquiryType')) {
                $table->string('inquiryType', 50)->nullable()->default('contact_inquiry')->after('status');
            }
            if (! Schema::hasColumn('inquiries', 'eventName')) {
                $table->string('eventName', 255)->nullable()->after('inquiryType');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('inquiries')) {
            return;
        }

        Schema::table('inquiries', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['inquiryType', 'eventName'],
                fn ($col) => Schema::hasColumn('inquiries', $col)
            ));
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
