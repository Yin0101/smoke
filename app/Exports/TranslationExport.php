<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;


class TranslationExport implements FromCollection, WithMapping, WithHeadings
{
    use Exportable;

    public function __construct()
    {
    }


    public function headings(): array
    {
        $headings = [
            'String Key (Don\'t change)',
        ];

        foreach(active_langs() as $lang){
            array_push($headings, $lang->name);
        }

        return $headings;
    }

    public function map($model): array
    {

        $data = [
            $model->string_key,
        ];

        foreach(active_langs() as $lang){
            $description = $model->descriptions->where('language_id', $lang->id)->first();
            array_push($data, $description ? $description->description : '');
        }
        
        return $data;
    }

    public function collection()
    {   
        $models = \App\Translation::with('descriptions')->arrange()->get();
        return  $models;
    }


}