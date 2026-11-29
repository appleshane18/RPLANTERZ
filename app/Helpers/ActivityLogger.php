<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ActivityLogger
{
    public static function log(
        string $description,
        string $module = 'System',
        ?int $userId = null,
        ?int $branchId = null
    ): void {
        try {
            $table = collect(['activity_logs', 'activity_log', 'audit_logs'])
                ->first(fn(string $name) => Schema::hasTable($name));

            if (! $table) {
                Log::info("[{$module}] {$description}", [
                    'user_id' => $userId,
                    'branch_id' => $branchId,
                ]);
                return;
            }

            $columns = Schema::getColumnListing($table);
            $payload = [];

            foreach (
                [
                    'user_id' => $userId,
                    'branch_id' => $branchId,
                    'module' => $module,
                    'action' => $description,
                    'description' => $description,
                    'created_at' => now(),
                    'updated_at' => now(),
                ] as $column => $value
            ) {
                if (in_array($column, $columns, true)) {
                    $payload[$column] = $value;
                }
            }

            if ($payload !== []) {
                DB::table($table)->insert($payload);
            }
        } catch (Throwable $e) {
            Log::warning('ActivityLogger failed to write log: ' . $e->getMessage());
        }
    }
}
