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
        Schema::create('landing_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->string('offer_id')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('status')->default('draft'); // draft, published
            $table->string('render_type')->default('custom_code'); // custom_code, template
            $table->mediumText('head_code')->nullable();
            $table->longText('html_content')->nullable();
            $table->mediumText('custom_css')->nullable();
            $table->mediumText('custom_js')->nullable();
            $table->mediumText('body_end_code')->nullable();
            $table->string('cta_label')->nullable();
            $table->string('cta_action_type')->default('checkout'); // checkout, custom_url
            $table->string('product_type')->default('course');
            $table->string('checkout_type')->default('course_checkout');
            $table->boolean('is_course_checkout')->default(true);
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->text('tracking_codes')->nullable();
            $table->text('settings')->nullable(); // JSON settings stored as text
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_pages');
    }
};
