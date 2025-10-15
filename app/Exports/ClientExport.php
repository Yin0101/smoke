<?php

namespace App\Exports;

use App\Models\LeafletClient;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class ClientExport implements FromCollection, WithMapping, WithHeadings, WithColumnWidths{
    //protected $product;

    public function __construct()
    {

    }

    public function columnWidths(): array
    {
        return [
            'A' => 15,
            'B' => 10,   
            'C' => 15,            
            'D' => 15,   
            'E' => 40,   
            'F' => 35,   
            'G' => 10,   
            'H' => 35,   
            'I' => 25,   
        ];
    }

    public function headings(): array
    {        
        $headings = [
            '日期',
            '檔頭',
            '電話',
            '名',
            '食咩煙',
            '推薦',
            '來源',
            '備註',
            'Created At',
        ];

        return $headings;
    }

    public function map($data): array
    {
        $data = [
            $data->date,
            $data->boss,
            $data->tel,
            $data->name,
            $data->smoke,
            $data->recommended,
            $data->referred_by,
            $data->remark,
            $data->created_at,
        ];
        
        return $data;
    }

    public function collection()
    {   
        $data = \App\LeafletClientList::orderBy('created_at','DESC')->get();
        return $data;
    }
}