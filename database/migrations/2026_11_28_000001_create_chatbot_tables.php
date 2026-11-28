<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_messages', function (Blueprint $table) {
            $table->id();
            $table->string('visitor_token', 64)->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('role', 20); // 'user' or 'assistant'
            $table->text('content');
            $table->timestamps();
        });

        Schema::create('chatbot_leads', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('visitor_token', 64)->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 120)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('device_type', 120)->nullable();
            $table->string('device_model', 160)->nullable();
            $table->string('quantity', 60)->nullable();
            $table->string('condition', 120)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('new'); // new, contacted, converted, closed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_leads');
        Schema::dropIfExists('chatbot_messages');
    }
};
