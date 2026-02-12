<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SoltcompositionTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return ['name', 'description', 'image', 'is_active'];
    }

    public function array(): array
    {
        return [
            ['Paracetamol', 'Pain reliever and fever reducer', 'paracetamol.png', 1],
            ['Ibuprofen', 'Anti-inflammatory medicine', 'ibuprofen.png', 1],
            ['Amoxicillin', 'Antibiotic medicine', 'amoxicillin.png', 1],
            ['Cetirizine', 'Allergy relief medicine', 'cetirizine.png', 1],
        ];
    }
}
