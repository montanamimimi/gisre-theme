<?php

class GetGeothermalData
{
    private $table = [];
    public array $data = [];
    public array $options = [];

    public function __construct()
    {
        $this->options = [
            'KUR' =>  __('Курильские острова', 'gisre-plugin'), 
            'GEOE' => __('Камчатка', 'gisre-plugin'),
            'KAV' => __('Северный Кавказ', 'gisre-plugin')
        ];
        $this->table = $this->getTable();
        $this->data = $this->formatData();
        
    }

    private function getTable()
    {
        global $wpdb;
        $tablename = $wpdb->prefix . 'geodata';

        $suggestedType = false;

        if (isset($_GET['type'])) {
            $suggestedType = $_GET['type'];
        }   

        if ($suggestedType && isset($this->options[$suggestedType])) {

            $query = $wpdb->prepare(
                "SELECT * FROM {$tablename} WHERE `type` = %s ORDER BY id DESC",
                $suggestedType
            );

        } else {
            $query = "SELECT * FROM $tablename ORDER BY id DESC";           
        }

        return $wpdb->get_results($query); 
    }

    private function formatData(): array
    {
        $geoData = [];
        $current_lang = apply_filters( 'wpml_current_language', NULL );
        $translated = array();

        foreach ($this->table as $item) {
            $object = new stdClass();
            $object->id = $item->id;
            $object->lat = $item->lat;
            $object->lon = $item->lon;
            $object->linkshort = $item->linkshort;
            $object->absolute = $item->absolute;
            $object->truthplace = $item->truthplace;
            $object->year = $item->year;
            if ($item->translated && ($current_lang == 'en')) {                
                $object->name = $item->name_en;
                $object->oopt = $item->oopt_en;
                $object->location = $item->location_en;
                $object->ready = $item->ready_en;
                $object->ph = $item->ph_en;
                $object->minclass = $item->minclass_en;
                $object->balneol = $item->balneol_en;
                $object->perspective = $item->perspective_en;
                $object->powerpr = $item->powerpr_en;
                $object->dop = $item->dop_en;
                $object->tclass = $item->tclass_en;
                $object->wellsnumber = $item->wellsnumber_en;
                $object->province = $item->province_en;
                $object->temperaturedep = $item->temperaturedep_en;
                $object->potresourse = $item->potresourse_en;
                $object->debit = $item->debit_en;
                
            } else {
                $object->name = $item->name;
                $object->oopt = $item->power;
                $object->location = $item->location;
                $object->ready = $item->link;
                $object->ph = $item->source;
                $object->minclass = $item->function;
                $object->balneol = $item->river;
                $object->perspective = $item->check_obj;
                $object->powerpr = $item->powerpr;
                $object->dop = $item->pp;
                $object->tclass = $item->gen;
                $object->wellsnumber = $item->date;
                $object->province = $item->holder;
                $object->temperaturedep = $item->picture;
                $object->potresourse = $item->potresourse;
                $object->debit = $item->debit;
            }

            array_push($translated, $object);            
        }

        foreach ($translated as $row) {

            $name = $row->name;
            if ($row->location != null and $row->location != " ") {
                $name .= ", " . $row->location;  
            }

            if ($row->province != null and $row->province != " ") {
                $name .= ", " . __('геотермальная провинция', 'gisre-plugin') .": " . $row->province; 
            }    

            $geo = [
                'id' => $row->id,
                'name' => $name,
                'items' => [                 
                    [
                        'label' => __('Геотермальная провинция', 'gisre-plugin'),
                        'value' => $row->province,
                        'units' => '',
                    ],                       
                    [
                        'label' => __('Координаты', 'gisre-plugin'),
                        'value' => $row->lat . ', ' . $row->lon,
                        'units' => '',
                    ],         
                    [
                        'label' => __('В состав какого ООПТ входит', 'gisre-plugin'),
                        'value' => $row->oopt,
                        'units' => '',
                    ],      
                    
                    [
                        'label' => __('Абсолютная отметка', 'gisre-plugin'),
                        'value' => $row->absolute,
                        'units' => '',
                    ], 
                    
                    [
                        'label' => __('Количество источников', 'gisre-plugin'),
                        'value' => $row->wellsnumber,
                        'units' => '',
                    ],                     
                    [
                        'label' => __('Современное использование', 'gisre-plugin'),
                        'value' => $row->powerpr,
                        'units' => '',
                    ],   
                    [
                        'label' => __('Перспективная область эксплуатации', 'gisre-plugin'),
                        'value' => $row->perspective,
                        'units' => '',
                    ],   
                    
                    [
                        'label' => __('Уровень подготовленности и использования', 'gisre-plugin'),
                        'value' => $row->ready,
                        'units' => '',
                    ],   
                    [
                        'label' => __('Бальнеологическая характеристика вод', 'gisre-plugin'),
                        'value' => $row->balneol,
                        'units' => '',
                    ],        
                    
                    [
                        'label' => __('Минерализация', 'gisre-plugin'),
                        'value' => $row->year,
                        'units' => __('г/л', 'gisre-plugin'),
                    ],   
                    [
                        'label' => __('Классификация по минерализации', 'gisre-plugin'),
                        'value' => $row->minclass,
                        'units' => '',
                    ],   
                    [
                        'label' => 'pH',
                        'value' => $row->linkshort,
                        'units' => '',
                    ],   
                    [
                        'label' => __('Классификация по pH', 'gisre-plugin'),
                        'value' => $row->ph,
                        'units' => '',
                    ],                                                                                   
                    [
                        'label' => __('Максимальная температура', 'gisre-plugin'),
                        'value' => $row->truthplace,
                        'units' => '',
                    ],      
                    [
                        'label' => __('Классификация по температуре', 'gisre-plugin'),
                        'value' => $row->tclass,
                        'units' => '',
                    ],      
                    [
                        'label' => __('Суммарный дебит, л/с или кг/с', 'gisre-plugin'),
                        'value' => $row->debit,
                        'units' => '',
                    ],      
                    [
                        'label' => __('Температура на глубине', 'gisre-plugin'),
                        'value' => $row->temperaturedep,
                        'units' => '',
                    ],     
                    [
                        'label' => __('Потенциальные ресурсы термальных вод', 'gisre-plugin'),
                        'value' => $row->potresourse,
                        'units' => '',
                    ],     
                    [
                        'label' => '',
                        'value' => $row->dop,
                        'units' => '',
                    ],                                                                                                                               
                ]
                                                              
            ];
            array_push($geoData, $geo);
        }
        return $geoData;
    }    
}