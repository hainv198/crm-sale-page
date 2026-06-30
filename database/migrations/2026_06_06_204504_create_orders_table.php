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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
            $table->foreignId('landing_page_id')->nullable()->constrained('landing_pages')->onDelete('set null');
            $table->string('offer_id')->nullable();
            $table->string('product_type')->default('course');
            $table->string('checkout_type')->default('course_checkout');
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('final_amount', 15, 2)->default(0);
            $table->string('status')->default('pending'); // pending, paid, success, failed, cancelled, refunded, expired
            $table->string('payment_status')->default('pending'); // pending, partial, paid
            $table->string('payment_method')->default('bank_transfer'); // bank_transfer, qr, payos, momo, vnpay
            $table->string('payment_content')->nullable()->index(); // Transfer memo code (e.g. DH1001)
            $table->string('transaction_id')->nullable(); // transaction code from bank/gateway
            $table->string('source')->nullable();
            $table->string('utm_source')->nullable();
            $table->string('utm_medium')->nullable();
            $table->string('utm_campaign')->nullable();
            $table->unsignedBigInteger('affiliate_id')->nullable();
            $table->text('metadata')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
