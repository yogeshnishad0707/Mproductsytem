<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        // DB::table('product_categories')->truncate();

        $now = Carbon::now();

        // =====================
        // Parent Categories
        // =====================
        $parents = [
            [
                'id' => 1,
                'name' => 'Tablets',
                'code' => 'TAB',
                'parent_id' => null,
                'description' => 'Solid oral dosage forms',
                'image' => 'categories/tablets.png',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => 'Capsules',
                'code' => 'CAP',
                'parent_id' => null,
                'description' => 'Gelatin & HPMC capsules',
                'image' => 'categories/capsules.png',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'name' => 'Syrups & Suspensions',
                'code' => 'SYR',
                'parent_id' => null,
                'description' => 'Liquid oral medicines',
                'image' => 'categories/syrups.png',
                'sort_order' => 3,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'name' => 'Injections',
                'code' => 'INJ',
                'parent_id' => null,
                'description' => 'Injectable formulations',
                'image' => 'categories/injections.png',
                'sort_order' => 4,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('product_categories')->insert($parents);

        // =====================
        // Sub Categories
        // =====================
        $children = [
            // Tablets
            [
                'name' => 'Antibiotic Tablets',
                'code' => 'TAB-AB',
                'parent_id' => 1,
                'description' => 'Antibacterial tablet medicines',
                'image' => 'categories/antibiotic-tablets.png',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Pain Relief Tablets',
                'code' => 'TAB-PR',
                'parent_id' => 1,
                'description' => 'Analgesic & antipyretic tablets',
                'image' => 'categories/pain-tablets.png',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Capsules
            [
                'name' => 'Vitamin Capsules',
                'code' => 'CAP-VIT',
                'parent_id' => 2,
                'description' => 'Multivitamin capsules',
                'image' => 'categories/vitamin-capsules.png',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Antifungal Capsules',
                'code' => 'CAP-AF',
                'parent_id' => 2,
                'description' => 'Fungal infection capsules',
                'image' => 'categories/antifungal-capsules.png',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Syrups
            [
                'name' => 'Cough Syrups',
                'code' => 'SYR-CO',
                'parent_id' => 3,
                'description' => 'Dry & wet cough syrups',
                'image' => 'categories/cough-syrup.png',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Injections
            [
                'name' => 'Antibiotic Injections',
                'code' => 'INJ-AB',
                'parent_id' => 4,
                'description' => 'Injectable antibiotics',
                'image' => 'categories/antibiotic-injection.png',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('product_categories')->insert($children);
    }
}
