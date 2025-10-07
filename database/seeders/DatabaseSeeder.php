<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call all seeders
        $this->call([
            RegionsSeeder::class,
            MarketsSeeder::class,
            ProductCategoriesSeeder::class,
            ProductsSeeder::class,
            MarketPricesSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
