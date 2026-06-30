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
        // 1. Add SSO columns to customers
        Schema::table('customers', function (Blueprint $table) {
            $table->string('sso_token')->nullable()->unique();
            $table->timestamp('sso_token_expires_at')->nullable();
        });

        // 2. Create enrollments table
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('course_code')->nullable();
            $table->unsignedBigInteger('crm_order_id')->nullable();
            $table->timestamp('access_starts_at')->nullable();
            $table->timestamp('access_ends_at')->nullable();
            $table->string('status')->default('active'); // active | revoked
            $table->timestamps();

            $table->unique(['customer_id', 'course_id']);
        });

        // 3. Create course_modules table
        Schema::create('course_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 4. Create course_lessons table
        Schema::create('course_lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('course_modules')->cascadeOnDelete();
            $table->string('title');
            $table->string('video_url')->nullable();
            $table->text('content')->nullable();
            $table->string('attachment_path')->nullable();
            $table->text('homework_requirement')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 5. Create lesson_progress table
        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained('course_lessons')->cascadeOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['customer_id', 'lesson_id']);
        });

        // 6. Create homework_submissions table
        Schema::create('homework_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained('course_lessons')->cascadeOnDelete();
            $table->text('solution_text')->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('status')->default('pending'); // pending | approved | rejected
            $table->text('feedback')->nullable();
            $table->foreignId('graded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('graded_at')->nullable();
            $table->timestamps();
        });

        // 7. Create certificates table
        Schema::create('certificates', function (Blueprint $table) {
            $table->string('id')->primary(); // format: RST-CERT-XXXXXXXXXX
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->timestamp('issued_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('homework_submissions');
        Schema::dropIfExists('lesson_progress');
        Schema::dropIfExists('course_lessons');
        Schema::dropIfExists('course_modules');
        Schema::dropIfExists('enrollments');
        
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['sso_token', 'sso_token_expires_at']);
        });
    }
};
