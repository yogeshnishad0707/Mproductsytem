<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PowerTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return ['name', 'description', 'image', 'is_active'];
    }

    public function array(): array
    {
        return [
            ['250 mg', 'Tablet strength 250 milligram', '250mg.png', 1],
            ['500 mg', 'Tablet strength 500 milligram', '500mg.png', 1],
            ['650 mg', 'Tablet strength 650 milligram', '650mg.png', 1],
            ['5 ml', 'Liquid dosage 5 ml', '5ml.png', 1],
        ];
    }
}
