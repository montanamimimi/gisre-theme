<?php

class GetMgesData
{
    private $table = [];
    public array $data = [];
    public array $options = [];

    public function __construct()
    {
        $this->table = $this->getTable();
        $this->data = $this->formatData();
    }

    private function getTable()
    {
        global $wpdb;
        $tablename = $wpdb->prefix . 'mges';
        $query = "SELECT * FROM $tablename";
        return $wpdb->get_results($query);        
    }

    private function formatData(): array
    {
        $mgesData = [];

        foreach ($this->table as $row) {
            $mges = [
                'id' => $row->id,
                'name' => $row->name,
                'items' => [
                    [
                        'label' => '',
                        'value' => $row->description,
                        'units' => '',
                    ],
                    [
                        'label' => 'Установленная мощность',
                        'value' => $row->power,
                        'units' => '',
                    ],
                    [
                        'label' => 'Среднегодовая выработка',
                        'value' => $row->poweryear,
                        'units' => '',
                    ],
                    [
                        'label' => 'Год запуска',
                        'value' => $row->year,
                        'units' => '',
                    ],
                    [
                        'label' => 'Тип оборудования',
                        'value' => $row->type,
                        'units' => '',
                    ],
                    [
                        'label' => 'Подробности',
                        'value' => '<a href="' . site_url() . '/wp-content/files/' . $row->pdf .'.pdf" target="_blank" download>Скачать Pdf</a>',
                        'units' => '',
                    ],  
                ]
                                                              
            ];
            array_push($mgesData, $mges);
        }
        return $mgesData;
    }    
}