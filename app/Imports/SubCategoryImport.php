<?php

namespace App\Imports;

use App\Models\SubCategory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;

class SubCategoryImport implements
    ToModel,
    WithHeadingRow,
    WithUpserts,
    WithValidation
{
    public function model(array $row)
    {
        return new SubCategory([
            'category_id' => $row['category_id'],
            'name'        => trim($row['name']),
            'code'        => $row['code'] ?? null,
            'description' => $row['description'] ?? null,
          
        ]);
    }

    public function uniqueBy()
    {
        return 'code'; // avoid duplicate subcategories
    }

    public function rules(): array
    {
        return [
            'category_id' => 'required',
            'name'        => 'required|string|max:255',
            'code'        => 'required|string|max:50',
          
        ];
    }
}
