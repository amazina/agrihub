<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketPricesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get product and market IDs
        $products = DB::table('products')->pluck('id', 'name');
        $markets = DB::table('markets')->pluck('id', 'name');
        
        $prices = [
            [
                'product_id' => $products['Coffee Beans'],
                'market_id' => $markets['Gakenke Market'],
                'price' => 850.00,
                'change_percentage' => 5.2,
                'last_updated' => now()
            ],
            [
                'product_id' => $products['Bananas'],
                'market_id' => $markets['Rubavu Market'],
                'price' => 250.00,
                'change_percentage' => -2.1,
                'last_updated' => now()->subHours(4)
            ],
            [
                'product_id' => $products['Maize'],
                'market_id' => $markets['Rwamagana Market'],
                'price' => 350.00,
                'change_percentage' => 1.8,
                'last_updated' => now()->subHours(6)
            ],
            [
                'product_id' => $products['Beans'],
                'market_id' => $markets['Huye Market'],
                'price' => 750.00,
                'change_percentage' => 3.5,
                'last_updated' => now()->subDay()
            ],
            [
                'product_id' => $products['Potatoes'],
                'market_id' => $markets['Kimironko Market'],
                'price' => 400.00,
                'change_percentage' => -0.5,
                'last_updated' => now()->subDay()
            ],
            [
                'product_id' => $products['Chili Peppers'],
                'market_id' => $markets['Kimironko Market'], // Changed from Musanze Market to Kimironko Market
                'price' => 1200.00,
                'change_percentage' => 8.7,
                'last_updated' => now()->subDays(2)
            ],
        ];

        DB::table('market_prices')->insert($prices);
    }
}