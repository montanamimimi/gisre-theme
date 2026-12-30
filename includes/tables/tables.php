<?php 

require_once __DIR__ . '/data/GetMgesData.php';
require_once __DIR__ . '/data/GetGeothermalData.php';

function get_table_data(string $source): array
{
    $sources = [
        'mges' => GetMgesData::class,
        'geodata' => GetGeothermalData::class,        
    ];

    if (!isset($sources[$source])) {
        return [];
    }

    $instance = new $sources[$source]();

    return [
        'data' => $instance->data,
        'filters' => $instance->options,
    ];
}
