<?php

namespace App\Imports;

use App\Models\Unit;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;

class UnitImport implements
    ToModel,
    WithHeadingRow,
    WithUpserts,
    WithValidation
{
    public function model(array $row)
    {
        return new Unit([
            'name'        => trim($row['name']),
            'description' => $row['description'] ?? null,
            'image'       => $row['image'] ?? null,
            'is_active'   => $row['is_active'] ?? 1,
        ]);
    }

    public function uniqueBy()
    {
        return 'name'; // prevent duplicate units
    }

    public function rules(): array
    {
        return [
            'name'      => 'required|string|max:255',
            'is_active' => 'nullable|in:0,1',
        ];
    }
}
