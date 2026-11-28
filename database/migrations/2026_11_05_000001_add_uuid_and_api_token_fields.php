<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Tables that require UUID exposure for non-sequential public IDs.
     */
    protected array $uuidTables = [
        'users',
        'pickup_requests',
        'partner_profiles',
        'assignments',
        'partner_documents',
        'custody_transfers',
        'processing_outcomes',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add nullable UUID columns to each target table
        foreach ($this->uuidTables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'uuid')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->uuid('uuid')->nullable()->after('id');
                });
            }
        }

        // 2. Add API token fields to users table if missing
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'api_token')) {
                    $table->string('api_token', 64)->nullable()->after('password');
                }
                if (!Schema::hasColumn('users', 'api_token_expires_at')) {
                    $table->timestamp('api_token_expires_at')->nullable()->after('api_token');
                }
            });
        }

        // 3. Backfill UUIDs for all existing records without data loss
        foreach ($this->uuidTables as $tableName) {
            if (Schema::hasTable($tableName)) {
                $records = DB::table($tableName)->whereNull('uuid')->select('id')->get();
                foreach ($records as $record) {
                    DB::table($tableName)->where('id', $record->id)->update([
                        'uuid' => (string) Str::uuid(),
                    ]);
                }
            }
        }

        // 4. Apply UNIQUE indexes to UUID columns
        foreach ($this->uuidTables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'uuid')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unique('uuid');
                });
            }
        }

        // 5. Apply UNIQUE index to api_token on users table
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'api_token')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('api_token');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'api_token')) {
                    $table->dropUnique(['api_token']);
                    $table->dropColumn(['api_token', 'api_token_expires_at']);
                }
            });
        }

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
