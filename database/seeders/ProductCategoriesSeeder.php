<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Cereals',
                'icon' => 'fa-wheat-alt'
            ],
            [
                'name' => 'Legumes',
                'icon' => 'fa-bean'
            ],
            [
                'name' => 'Fruits',
                'icon' => 'fa-apple-alt'
            ],
            [
                'name' => 'Vegetables',
                'icon' => 'fa-carrot'
            ],
            [
                'name' => 'Cash Crops',
                'icon' => 'fa-coffee'
            ],
        ];

        DB::table('product_categories')->insert($categories);
    }
}