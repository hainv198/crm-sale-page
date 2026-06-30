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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('slug')->unique();
            $table->string('product_type')->default('course'); // course, book, coaching, event, community, digital_product
            $table->text('description')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->decimal('sale_price', 15, 2)->nullable();
            $table->string('status')->default('active'); // active, inactive
            $table->string('thumbnail')->nullable();
            $table->string('zalo_group_url')->nullable();
            $table->string('support_phone')->nullable();
            $table->string('thank_you_title')->nullable();
            $table->text('thank_you_pending_message')->nullable();
            $table->text('thank_you_success_message')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
