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
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pickup_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('partner_id')->constrained('partner_profiles')->cascadeOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->cascadeOnDelete();
            $table->string('status')->default('offered')->index(); // offered, accepted, declined, withdrawn, completed
            $table->timestamp('offered_at')->useCurrent();
            $table->timestamp('responded_at')->nullable();
            $table->text('decline_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['partner_id', 'status']);
        });

        Schema::create('pickup_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pickup_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assignment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event_type'); // scheduled, arrived, collected, rescheduled, exception
            $table->timestamp('event_time')->useCurrent();
            $table->foreignId('actor_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('actual_quantity_collected')->nullable();
            $table->decimal('actual_weight_kg', 8, 2)->nullable();
            $table->string('collector_signature_token')->nullable();
            $table->boolean('customer_acknowledgement')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('custody_transfers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pickup_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('to_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('from_partner_id')->nullable()->constrained('partner_profiles')->nullOnDelete();
            $table->foreignId('to_partner_id')->nullable()->constrained('partner_profiles')->nullOnDelete();
            $table->timestamp('transfer_time')->useCurrent();
            $table->string('status')->default('pending'); // pending, acknowledged, disputed
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('processing_outcomes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pickup_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('partner_id')->constrained('partner_profiles')->cascadeOnDelete();
            $table->string('outcome_type'); // refurbished_reused, recycled_materials, safe_disposal, scrap
            $table->text('details');
            $table->unsignedInteger('quantity')->default(1);
            $table->text('recovered_materials_summary')->nullable(); // metals, plastics, precious metals
            $table->string('certificate_reference')->nullable();
            $table->foreignId('recorded_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('evidence_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pickup_request_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assignment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('uploader_id')->constrained('users')->cascadeOnDelete();
            $table->string('evidence_type'); // pickup_photo, handover_receipt, weight_slip, destruction_cert, recycle_report
            $table->string('file_path');
            $table->string('mime_type');
            $table->unsignedBigInteger('file_size');
            $table->string('file_hash')->nullable();
            $table->string('visibility')->default('partner_admin'); // admin_only, partner_admin, public_customer
            $table->timestamps();
        });

        Schema::create('request_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pickup_request_id')->constrained()->cascadeOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('reason')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('target_type')->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('request_status_histories');
        Schema::dropIfExists('evidence_files');
        Schema::dropIfExists('processing_outcomes');
        Schema::dropIfExists('custody_transfers');
        Schema::dropIfExists('pickup_events');
        Schema::dropIfExists('assignments');
    }
};
