<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get category IDs
        $categories = DB::table('product_categories')->pluck('id', 'name');
        
        $products = [
            [
                'name' => 'Coffee Beans',
                'variety' => 'Arabica',
                'category_id' => $categories['Cash Crops'],
                'unit' => 'kg',
                'description' => 'High quality Arabica coffee beans'
            ],
            [
                'name' => 'Bananas',
                'variety' => 'Cavendish',
                'category_id' => $categories['Fruits'],
                'unit' => 'bunch',
                'description' => 'Fresh Cavendish bananas'
            ],
            [
                'name' => 'Maize',
                'variety' => 'White',
                'category_id' => $categories['Cereals'],
                'unit' => 'kg',
                'description' => 'White maize grains'
            ],
            [
                'name' => 'Beans',
                'variety' => 'Red Kidney',
                'category_id' => $categories['Legumes'],
                'unit' => 'kg',
                'description' => 'Red kidney beans'
            ],
            [
                'name' => 'Potatoes',
                'variety' => 'Irish',
                'category_id' => $categories['Vegetables'],
                'unit' => 'kg',
                'description' => 'Irish potatoes'
            ],
            [
                'name' => 'Chili Peppers',
                'variety' => 'Long Red',
                'category_id' => $categories['Vegetables'],
                'unit' => 'kg',
                'description' => 'Long red chili peppers'
            ],
        ];

        DB::table('products')->insert($products);
    }
}