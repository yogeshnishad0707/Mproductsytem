<?php

namespace App\Imports;

use App\Models\Company;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\WithUpserts;

class CompanyImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    SkipsOnFailure,
    WithUpserts
{
    use SkipsFailures;

    public function model(array $row)
    {
        return new Company([
            'name'        => trim($row['name']),
            'description' => $row['description'] ?? null,
            'is_active'   => $row['is_active'] ?? 1,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|in:0,1',
        ];
    }

    public function uniqueBy()
    {
        return 'name';
    }
}
