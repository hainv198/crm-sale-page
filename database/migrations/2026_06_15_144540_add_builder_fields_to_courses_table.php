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
        Schema::table('courses', function (Blueprint $table) {
            $table->text('short_description')->nullable();
            $table->text('benefits')->nullable();
            $table->boolean('is_affiliate_enabled')->default(false);
            $table->string('difficulty_level')->default('intermediate'); // beginner, intermediate, advanced
            $table->boolean('is_public')->default(false);
            $table->boolean('allow_qa')->default(true);
            $table->foreignId('landing_page_id')->nullable()->constrained('landing_pages')->nullOnDelete();
            $table->string('external_landing_page_url')->nullable();
            $table->string('zoom_url')->nullable();
            $table->string('getresponse_sequence_id')->nullable();
            $table->string('webhook_mapping_keywords')->nullable();
            $table->string('affiliate_commission_type')->default('percent'); // percent, fixed
            $table->decimal('affiliate_commission_value', 15, 2)->default(0.00);
            $table->boolean('show_on_web')->default(true);
            $table->boolean('is_scheduled')->default(false);
            $table->string('intro_video_url')->nullable();
            $table->string('pricing_model')->default('paid'); // free, paid
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['landing_page_id']);
            $table->dropColumn([
                'short_description',
                'benefits',
                'is_affiliate_enabled',
                'difficulty_level',
                'is_public',
                'allow_qa',
                'landing_page_id',
                'external_landing_page_url',
                'zoom_url',
                'getresponse_sequence_id',
                'webhook_mapping_keywords',
                'affiliate_commission_type',
                'affiliate_commission_value',
                'show_on_web',
                'is_scheduled',
                'intro_video_url',
                'pricing_model',
            ]);
        });
    }
};
