<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'name',
            'generic_name',
            'company_id',
            'salt_composition_id',
            'category_id',
            'sub_category_id',
            'power_id',
            'unit_id',
            'hsn_code',
            'gst_percentage',
            'is_prescription_required',
            'description',
            'side_effects',
            'storage_instructions',
        ];
    }

    public function array(): array
    {
        return [
            [
                'Crocin 500',
                'Paracetamol',
                1,
                2,
                1,
                3,
                1,
                1,
                '3004',
                12,
                0,
                'Pain relief tablet',
                'Nausea',
                'Store below 25°C'
            ],
            [
                'Augmentin',
                'Amoxicillin + Clavulanate',
                2,
                5,
                2,
                4,
                2,
                1,
                '3004',
                12,
                1,
                'Antibiotic medicine',
                'Diarrhea',
                'Keep in cool dry place'
            ]
        ];
    }
}
