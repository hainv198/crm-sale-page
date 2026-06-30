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
        Schema::table('email_logs', function (Blueprint $table) {
            $table->foreignId('campaign_id')->nullable()->after('id')->constrained('email_campaigns')->onDelete('set null');
            $table->string('message_id')->nullable()->after('campaign_id');
            // We don't modify the existing status column directly because SQLite in testing doesn't support changing column types natively without external package.
            // But we will allow the code to insert any string (like 'delivered', 'opened', 'clicked', 'unsubscribed', 'bounced') to the status column.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('email_logs', function (Blueprint $table) {
            $table->dropForeign(['campaign_id']);
            $table->dropColumn(['campaign_id', 'message_id']);
        });
    }
};
