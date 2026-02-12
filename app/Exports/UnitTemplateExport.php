<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UnitTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return ['name', 'description', 'image', 'is_active'];
    }

    public function array(): array
    {
        return [
            ['Tablet', 'Solid dosage unit', 'tablet.png', 1],
            ['Capsule', 'Capsule dosage form', 'capsule.png', 1],
            ['Bottle', 'Liquid packaging unit', 'bottle.png', 1],
            ['Vial', 'Injectable vial unit', 'vial.png', 1],
        ];
    }
}
