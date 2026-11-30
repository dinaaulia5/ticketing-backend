<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel lama jika ada
        Schema::dropIfExists('asset_procurements');

        // 1. Tabel procurement_requests sesuai ERD
        Schema::create('procurement_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ticket_id')->nullable()->constrained('tickets')->nullOnDelete();
            $table->string('request_number', 50)->unique();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->string('status', 30)->default('pending'); // pending, approved, rejected
            $table->foreignUuid('requested_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        // 2. Tabel approvals sesuai ERD
        Schema::create('approvals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('procurement_request_id')->constrained('procurement_requests')->cascadeOnDelete();
            $table->foreignUuid('approver_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 30); // approved, rejected, pending
            $table->text('note')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approvals');
        Schema::dropIfExists('procurement_requests');
    }
};
