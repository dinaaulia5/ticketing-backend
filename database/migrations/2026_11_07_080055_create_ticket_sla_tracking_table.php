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
        Schema::create('ticket_sla_tracking', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('ticket_id')
                ->constrained('tickets')
                ->cascadeOnDelete();

            $table->foreignUuid('sla_policy_id')
                ->constrained('sla_policies')
                ->restrictOnDelete();

            $table->timestamp('start_time');
            $table->timestamp('due_time');
            $table->timestamp('resolved_time')->nullable();
            $table->string('status', 30)->default('running'); // 'running', 'achieved', 'breached', 'paused'

            $table->timestamps();

            $table->index(['ticket_id', 'status']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_sla_tracking');
    }
};
