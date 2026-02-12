<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SubCategoryTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
           'category_id',
            'name',
            'code',
            'description',
        ];
    }

    public function array(): array
    {
        return [
            [ 1,'Antibiotics', 'ANT', 'Antibiotic medicines'],
            [ 1,'Pain Killers', 'PK', 'Pain relief medicines'],
            [ 1,'Vitamins', 'VIT', 'Vitamin supplements'],
            [ 1,'Syrups', 'SYR', 'Liquid medicines'],
        ];
    }
}
