<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PackingTypeTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return ['name', 'description', 'image', 'is_active'];
    }

    public function array(): array
    {
        return [
            ['Strip', 'Tablet strip packing', 'strip.png', 1],
            ['Bottle', 'Bottle packaging', 'bottle.png', 1],
            ['Blister', 'Blister pack', 'blister.png', 1],
            ['Sachet', 'Small sachet pack', 'sachet.png', 0],
        ];
    }
}
