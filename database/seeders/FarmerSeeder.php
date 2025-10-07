<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Farmer;
use Illuminate\Support\Facades\DB;

class FarmerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing farmers
        DB::table('farmers')->delete();

        // Create sample farmers
        Farmer::create([
            'first_name' => 'Jean Marie',
            'last_name' => 'Kabanda',
            'email' => 'jeanmarie@example.com',
            'phone' => '+250788123456',
            'district' => 'Gakenke',
            'sector' => 'Mukarange',
            'cell' => 'Rugarama',
            'village' => 'Kigarama',
            'farm_size' => 2.50,
            'primary_crop' => 'Coffee Beans',
            'secondary_crops' => 'Bananas, Beans',
            'farming_since' => 2010,
            'national_id' => '1198506150001234',
            'date_of_birth' => '1985-06-15',
            'gender' => 'male',
            'verified' => true
        ]);

        Farmer::create([
            'first_name' => 'Uwimana',
            'last_name' => 'Diane',
            'email' => 'uwimana@example.com',
            'phone' => '+250788987654',
            'district' => 'Musanze',
            'sector' => 'Cyuve',
            'cell' => 'Kaguhu',
            'village' => 'Rugende',
            'farm_size' => 1.75,
            'primary_crop' => 'Bananas',
            'secondary_crops' => 'Beans, Maize',
            'farming_since' => 2015,
            'national_id' => '2199003200005678',
            'date_of_birth' => '1990-03-20',
            'gender' => 'female',
            'verified' => true
        ]);

        Farmer::create([
            'first_name' => 'Niyonzima',
            'last_name' => 'David',
            'email' => 'niyonzima@example.com',
            'phone' => '+250788456789',
            'district' => 'Rwamagana',
            'sector' => 'Kigabiro',
            'cell' => 'Mukaragata',
            'village' => 'Kabuye',
            'farm_size' => 3.20,
            'primary_crop' => 'Maize',
            'secondary_crops' => 'Beans, Cassava',
            'farming_since' => 2008,
            'national_id' => '1198212080009012',
            'date_of_birth' => '1982-12-08',
            'gender' => 'male',
            'verified' => false
        ]);
    }
}