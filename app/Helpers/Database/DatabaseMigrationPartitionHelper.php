<?php

namespace App\Helpers\Database;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseMigrationPartitionHelper
{
    public static function createTableWithPartitionsByHash(
        string $table,
        string $fields,
        callable $tableCallback,
        int $partitionsCount,
        string $connection = 'main',
    ) {
        static::createTableWithPartitions(
            table: $table,
            fields: $fields,
            method: 'HASH',
            tableCallback: $tableCallback,
            connection: $connection,
        );

        $db = DB::connection($connection);

        for ($i = 0; $i < $partitionsCount; $i++) {
            $db->statement("
                CREATE TABLE {$table}___{$i} PARTITION OF $table
                FOR VALUES WITH (MODULUS $partitionsCount, REMAINDER $i);
            ");
        }
    }

    private static function createTableWithPartitions(
        string $table,
        string $fields,
        string $method,
        callable $tableCallback,
        string $connection,
    ) {
        $db = DB::connection($connection);
        $schema = Schema::connection($connection);

        $schema->dropIfExists($table);
        $db->enableQueryLog();

        $tableCallback($table);

        $queries = $db->getRawQueryLog();
        $queries = Arr::pluck($queries, 'raw_query');

        $createTableQuery = array_shift($queries);
        $remainingQueries = $queries;

        $primaryKeys = null;

        if (preg_match('/"(\w+)"\s+[^,"]*primary key/i', $createTableQuery, $matches)) {
            $primaryKeys = [$matches[1]];
            $createTableQuery = str_replace('primary key', '', $createTableQuery);
        }

        foreach ($remainingQueries as $key => $query) {
            if (preg_match('/add\s+primary\s+key\s*\(([^)]+)\)/i', $query, $matches)) {
                $primaryKeys = array_map(
                    fn($column) => trim($column, " \t\n\r\0\x0B\""),
                    explode(',', $matches[1]),
                );

                unset($remainingQueries[$key]);
                break;
            }
        }

        if ($primaryKeys === null) {
            throw new \Exception("PK for {$table} not detected");
        }

        $partitionFields = array_map('trim', explode(',', $fields));
        $primaryKeys = array_values(array_unique(array_merge($primaryKeys, $partitionFields)));

        $createTableQuery = substr($createTableQuery, 0, strrpos($createTableQuery, ')'));
        $createTableQuery .= ', PRIMARY KEY (' . implode(', ', $primaryKeys) . ")) PARTITION BY $method ($fields)";

        $queries = array_merge([$createTableQuery], array_values($remainingQueries));

        $schema->dropIfExists($table);

        foreach ($queries as $query) {
            $db->statement($query);
        }

        $db->flushQueryLog();
        $db->disableQueryLog();
    }
}
