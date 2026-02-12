<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithUpserts;

class ProductImport implements
    ToModel,
    WithHeadingRow,
    WithValidation,
    WithUpserts
{
    public function model(array $row)
    {
        return new Product([
            'name'                     => trim($row['name']),
            'generic_name'             => $row['generic_name'] ?? null,
            'company_id'               => $row['company_id'],
            'salt_composition_id'      => $row['salt_composition_id'] ?? null,
            'category_id'              => $row['category_id'],
            'sub_category_id'          => $row['sub_category_id'] ?? null,
            'power_id'                 => $row['power_id'] ?? null,
            'unit_id'                  => $row['unit_id'] ?? null,
            'hsn_code'                 => $row['hsn_code'] ?? null,
            'gst_percentage'           => $row['gst_percentage'] ?? 0,
            'is_prescription_required' => $row['is_prescription_required'] ?? 0,
            'description'              => $row['description'] ?? null,
            'side_effects'             => $row['side_effects'] ?? null,
            'storage_instructions'     => $row['storage_instructions'] ?? null,
        ]);
    }

    public function uniqueBy()
    {
        return ['name', 'company_id'];
    }

    public function rules(): array
    {
        return [
            'name'                     => 'required|string|max:255',
            'company_id'               => 'required|exists:companies,id',
            'category_id'              => 'required|exists:product_categories,id',
            'sub_category_id'          => 'nullable|exists:sub_categories,id',
            'salt_composition_id'      => 'nullable|exists:salt_compositions,id',
            'power_id'                 => 'nullable|exists:powers,id',
            'unit_id'                  => 'nullable|exists:units,id',
            'gst_percentage'           => 'nullable|numeric|min:0|max:100',
            'is_prescription_required' => 'nullable|in:0,1',
        ];
    }
}
