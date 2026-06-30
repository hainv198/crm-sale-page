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
        // 1. Get the actual foreign key constraint name from database schema catalog
        $foreignKeys = Schema::getForeignKeys('payment_transactions');
        $fkName = collect($foreignKeys)->first(function ($fk) {
            return in_array('order_id', $fk['columns']);
        })['name'] ?? null;

        // 2. Drop the foreign key constraint if it exists in the database
        if ($fkName) {
            Schema::table('payment_transactions', function (Blueprint $table) use ($fkName) {
                $table->dropForeign($fkName);
            });
        }

        // 3. Make order_id column nullable
        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->foreignId('order_id')->nullable()->change();
        });

        // 4. Re-create the foreign key constraint cleanly
        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $foreignKeys = Schema::getForeignKeys('payment_transactions');
        $fkName = collect($foreignKeys)->first(function ($fk) {
            return in_array('order_id', $fk['columns']);
        })['name'] ?? null;

        if ($fkName) {
            Schema::table('payment_transactions', function (Blueprint $table) use ($fkName) {
                $table->dropForeign($fkName);
            });
        }

        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->foreignId('order_id')->nullable(false)->change();
        });

        Schema::table('payment_transactions', function (Blueprint $table) {
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        });
    }
};
