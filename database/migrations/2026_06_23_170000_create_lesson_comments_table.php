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
        Schema::create('lesson_comments', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('lesson_id')->constrained('course_lessons')->onDelete('cascade');
            $blueprint->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('cascade');
            $blueprint->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $blueprint->foreignId('parent_id')->nullable()->constrained('lesson_comments')->onDelete('cascade');
            $blueprint->text('content');
            $blueprint->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lesson_comments');
    }
};
