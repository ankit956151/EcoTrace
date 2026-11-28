<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Tables exposed through the public API that still used numeric IDs.
     */
    protected array $uuidTables = [
        'ewaste_categories',
        'services',
        'how_it_works_steps',
        'faqs',
        'testimonials',
        'blog_articles',
        'pickup_request_items',
        'request_status_histories',
        'pickup_events',
    ];

    public function up(): void
    {
        foreach ($this->uuidTables as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'uuid')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->uuid('uuid')->nullable()->after('id');
            });

            DB::table($tableName)
                ->whereNull('uuid')
                ->select('id')
                ->orderBy('id')
                ->chunk(500, function ($rows) use ($tableName) {
                    foreach ($rows as $row) {
                        DB::table($tableName)->where('id', $row->id)->update([
                            'uuid' => (string) Str::uuid(),
                        ]);
                    }
                });

            Schema::table($tableName, function (Blueprint $table) {
                $table->unique('uuid');
            });
        }
    }

    public function down(): void
    {
        foreach ($this->uuidTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'uuid')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropUnique(['uuid']);
                    $table->dropColumn('uuid');
                });
            }
        }
    }
};
