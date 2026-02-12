<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductCategoryTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return ['name', 'code', 'description'];
    }

    public function array(): array
    {
        return [
            ['Tablets', 'TAB', 'Tablet medicines category'],
            ['Capsules', 'CAP', 'Capsule medicines'],
            ['Syrups', 'SYR', 'Liquid oral medicines'],
            ['Injections', 'INJ', 'Injectable medicines'],
        ];
    }
}
