<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get region IDs
        $regions = DB::table('regions')->pluck('id', 'name');
        
        $markets = [
            [
                'name' => 'Kimironko Market',
                'region_id' => $regions['Kigali City'],
                'location' => 'Kimironko, Kigali',
                'contact_info' => 'Phone: +250 788 000 000'
            ],
            [
                'name' => 'Gakenke Market',
                'region_id' => $regions['Northern Province'],
                'location' => 'Gakenke Town',
                'contact_info' => 'Phone: +250 788 000 001'
            ],
            [
                'name' => 'Rwamagana Market',
                'region_id' => $regions['Eastern Province'],
                'location' => 'Rwamagana Town',
                'contact_info' => 'Phone: +250 788 000 002'
            ],
            [
                'name' => 'Huye Market',
                'region_id' => $regions['Southern Province'],
                'location' => 'Huye Town',
                'contact_info' => 'Phone: +250 788 000 003'
            ],
            [
                'name' => 'Rubavu Market',
                'region_id' => $regions['Western Province'],
                'location' => 'Rubavu Town',
                'contact_info' => 'Phone: +250 788 000 004'
            ],
        ];

        DB::table('markets')->insert($markets);
    }
}