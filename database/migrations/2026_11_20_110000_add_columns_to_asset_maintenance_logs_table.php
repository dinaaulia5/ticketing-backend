<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asset_maintenance_logs', function (Blueprint $table) {
            $table->foreignUuid('asset_id')->nullable()->after('id')->constrained('assets')->cascadeOnDelete();
            $table->foreignUuid('ticket_id')->nullable()->after('asset_id')->constrained('tickets')->nullOnDelete();
            $table->foreignUuid('performed_by')->nullable()->after('ticket_id')->constrained('users')->nullOnDelete();
            $table->string('maintenance_type', 30)->default('corrective')->after('performed_by'); // corrective, preventive, upgrade
            $table->string('title', 150)->after('maintenance_type');
            $table->text('description')->nullable()->after('title');
            $table->string('vendor_name', 100)->nullable()->after('description');
            $table->decimal('cost', 15, 2)->default(0)->after('vendor_name');
            $table->date('start_date')->after('cost');
            $table->date('completion_date')->nullable()->after('start_date');
            $table->string('status', 30)->default('in_progress')->after('completion_date'); // in_progress, completed, cancelled
        });
    }

    public function down(): void
    {
        Schema::table('asset_maintenance_logs', function (Blueprint $table) {
            $table->dropForeign(['asset_id']);
            $table->dropForeign(['ticket_id']);
            $table->dropForeign(['performed_by']);
            $table->dropColumn([
                'asset_id',
                'ticket_id',
                'performed_by',
                'maintenance_type',
                'title',
                'description',
                'vendor_name',
                'cost',
                'start_date',
                'completion_date',
                'status',
            ]);
        });
    }
};
