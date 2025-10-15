<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;

class TranslationImport implements ToCollection, WithMultipleSheets
{


    public function collection(Collection $rows)
    {

        DB::beginTransaction();

        $field_array = [
            'string_key',
        ];
      
        $cols = [];

        $active_langs = active_langs();
        $zh_hant_index = $active_langs->search(function($lang){
            return $lang->code == 'zh-hant';
        });

        foreach ($rows as $key => $row){
            if($key == 0){
                continue;
            }

            foreach ($field_array as $field_name) {
                $$field_name = trim($row[array_search($field_name, $field_array)]);
            }

            if(empty($string_key)){
                continue;
            }

            $translation = \App\Translation::firstOrCreate(['string_key' => $string_key]);
            
            

            foreach($active_langs as $key => $lang){
                $description = $row[count($field_array) + $key];

                if($lang->code == 'zh-hans' && $zh_hant_index != -1 && empty($description)){
                    $description = auto_translate_chinese($row[count($field_array) + $zh_hant_index], 'zh-hans');
                }

                $description = $translation->descriptions()->updateOrCreate(['language_id' => $lang->id], [
                    'description' => $description
                ]);
            }
        }

        DB::commit();
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

}