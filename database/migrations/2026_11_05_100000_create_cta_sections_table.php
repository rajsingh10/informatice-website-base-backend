<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * CTA (Call To Action) Section — supports dynamic buttons, badge, title, description, highlights, etc.
     */
    public function up(): void
    {
        if (! Schema::hasTable('cta_sections')) {
            Schema::create('cta_sections', function (Blueprint $table) {
                $table->id();

                // Section visibility (enable / disable the entire section)
                $table->boolean('is_active')->default(true);

                // Badge / eyebrow above the title
                $table->string('badge_text')->nullable()->default('Priority Care • 100% Confidential Consultations');
                $table->boolean('badge_visible')->default(true);

                // Main heading
                $table->string('title', 500)->default('Ready to Begin Your Wellness & Fertility Journey?');

                // Sub-heading / description
                $table->text('description')->nullable();

                // Highlights / bullet points checklist
                $table->json('highlights')->nullable();

                // Background color / image
                $table->string('bg_color', 50)->nullable()->default('#10754a');
                $table->string('bg_image', 2048)->nullable();

                // Dynamic buttons array stored as JSON
                // Each button: { id, label, url, icon, type, is_active, order }
                $table->json('buttons')->nullable();

                $table->timestamps();
            });
        } else {
            Schema::table('cta_sections', function (Blueprint $table) {
                if (! Schema::hasColumn('cta_sections', 'highlights')) {
                    $table->json('highlights')->nullable()->after('description');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cta_sections');
    }
};
