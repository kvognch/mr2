<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TABLES = [
        'contractor_categories',
        'contractor_contractor_category',
        'contractor_geo_unit',
        'contractor_pir_resource_type',
        'contractor_reviews',
        'contractor_smr_resource_type',
        'contractor_tariffs',
        'contractors',
        'editorial_rubrics',
        'failed_jobs',
        'geo_units',
        'information_pages',
        'password_reset_tokens',
        'personal_access_tokens',
        'publications',
        'ratings',
        'resource_types',
        'service_requests',
        'service_reviews',
        'settings',
        'users',
    ];

    public function up(): void
    {
        $this->convert('without', 'with');
    }

    public function down(): void
    {
        $this->convert('with', 'without');
    }

    private function convert(string $from, string $to): void
    {
        $connection = DB::connection();
        if ($connection->getDriverName() !== 'pgsql') {
            return;
        }

        $connection->statement("SET LOCAL lock_timeout = '5s'");
        $grammar = $connection->getQueryGrammar();
        $tables = $connection->table('information_schema.columns')
            ->whereRaw('table_schema = current_schema()')
            ->whereIn('table_name', self::TABLES)
            ->where('data_type', "timestamp {$from} time zone")
            ->orderBy('table_name')
            ->orderBy('ordinal_position')
            ->get(['table_name', 'column_name', 'datetime_precision'])
            ->groupBy('table_name');

        foreach ($tables as $table => $columns) {
            $changes = $columns->map(function ($column) use ($grammar, $to) {
                $name = $grammar->wrap($column->column_name);
                $precision = (int) $column->datetime_precision;

                return "ALTER COLUMN {$name} TYPE timestamp({$precision}) {$to} time zone"
                    ." USING ({$name} AT TIME ZONE 'UTC')";
            })->implode(', ');

            $connection->statement('ALTER TABLE '.$grammar->wrapTable($table).' '.$changes);
        }
    }
};
