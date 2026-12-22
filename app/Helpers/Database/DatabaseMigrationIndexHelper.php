<?php

namespace App\Helpers\Database;

use Illuminate\Support\Facades\DB;

class DatabaseMigrationIndexHelper
{
    public static function createLowerIndex(
        string $table,
        string $field,
        ?string $scopeField = null,
        bool $isUnique = false,
    ): void {
        $name = "{$table}_{$field}_lower_index";
        $columns = array_filter([$scopeField, "LOWER($field)"]);
        $columns = implode(', ', $columns);
        $unique = $isUnique ? 'UNIQUE ' : '';

        DB::statement("CREATE {$unique}INDEX $name ON \"$table\" ($columns)");
    }
}
