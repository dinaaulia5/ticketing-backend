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
        Schema::table('ticket_sla_tracking', function (Blueprint $table) {
            $table->timestamp('near_breach_notified_at')->nullable()->after('total_paused_seconds');
            $table->timestamp('breached_notified_at')->nullable()->after('near_breach_notified_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_sla_tracking', function (Blueprint $table) {
            $table->dropColumn(['near_breach_notified_at', 'breached_notified_at']);
        });
    }
};
