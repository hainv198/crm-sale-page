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
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('gateway')->default('sepay'); // sepay, payos, manual, momo, vnpay
            $table->string('transaction_code')->nullable()->index(); // transaction ref from gateway
            $table->decimal('amount', 15, 2)->default(0);
            $table->string('content')->nullable(); // transfer note / transaction content
            $table->string('status')->default('success'); // success, failed, pending
            $table->longText('raw_payload')->nullable(); // full webhook payload JSON
            $table->timestamp('received_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
