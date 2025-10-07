<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            ['name' => 'Kigali City'],
            ['name' => 'Eastern Province'],
            ['name' => 'Western Province'],
            ['name' => 'Northern Province'],
            ['name' => 'Southern Province'],
        ];

        DB::table('regions')->insert($regions);
    }
}