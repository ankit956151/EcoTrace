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
        Schema::create('ewaste_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->string('hazardous_level')->default('low'); // low, medium, high
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('pickup_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference_no')->unique(); // e.g., REQ-2026-0001
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->nullable()->constrained()->nullOnDelete();
            $table->string('pickup_address');
            $table->string('pickup_city');
            $table->string('pickup_postal_code');
            $table->date('preferred_date');
            $table->string('preferred_time_slot'); // '09:00 - 12:00', '13:00 - 17:00'
            $table->text('special_instructions')->nullable();
            $table->string('current_status')->default('submitted')->index();
            // States: submitted, under_review, assigned, accepted, scheduled, collected, in_handover, under_assessment, completed, cancelled, rejected
            $table->timestamps();

            $table->index(['current_status', 'created_at']);
            $table->index(['user_id', 'current_status']);
        });

        Schema::create('pickup_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pickup_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('ewaste_categories')->cascadeOnDelete();
            $table->string('item_name');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('estimated_weight_kg', 8, 2)->nullable();
            $table->string('condition')->default('scrap'); // working, repairable, scrap, hazardous
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pickup_request_items');
        Schema::dropIfExists('pickup_requests');
        Schema::dropIfExists('ewaste_categories');
    }
};
