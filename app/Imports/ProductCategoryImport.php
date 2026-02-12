<?php

namespace App\Imports;

use App\Models\ProductCategory;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class ProductCategoryImport implements ToModel, WithHeadingRow, WithUpserts
{
    public function model(array $row)
    {
        return new ProductCategory([
            'name'        => trim($row['name']),
            'code'        => $row['code'] ?? null,
            'description' => $row['description'] ?? null,
          
        ]);
    }

    public function uniqueBy()
    {
        return 'code'; // avoid duplicate categories
    }
}
