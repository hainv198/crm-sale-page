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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('source')->nullable();
            $table->foreignId('first_landing_page_id')->nullable()->constrained('landing_pages')->onDelete('set null');
            $table->string('status')->default('active'); // active, blacklisted, vip
            $table->decimal('total_spent', 15, 2)->default(0);
            $table->text('note')->nullable();
            $table->unsignedBigInteger('sale_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
