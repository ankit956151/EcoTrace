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
        Schema::table('ewaste_categories', function (Blueprint $table) {
            if (!Schema::hasColumn('ewaste_categories', 'image_path')) {
                $table->string('image_path')->nullable()->after('description');
            }
            if (!Schema::hasColumn('ewaste_categories', 'icon')) {
                $table->string('icon')->nullable()->after('image_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ewaste_categories', function (Blueprint $table) {
            if (Schema::hasColumn('ewaste_categories', 'icon')) {
                $table->dropColumn('icon');
            }
            if (Schema::hasColumn('ewaste_categories', 'image_path')) {
                $table->dropColumn('image_path');
            }
        });
    }
};
