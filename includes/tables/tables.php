<?php 

require_once __DIR__ . '/data/GetMgesdata.php';

function get_table_data(string $source): array
{
    $sources = [
        'mges' => GetMgesdata::class,
        // 'students' => GetStudentsData::class,
        // 'api' => GetApiData::class,
    ];

    if (!isset($sources[$source])) {
        return [];
    }

    $instance = new $sources[$source]();

    return $instance->data;
}