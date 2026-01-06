<?php

namespace Database\Seeders;

use App\Models\CountryPricing;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CountryPricingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = [
            [
                'country_name' => 'الأردن',
                'country_code' => 'jordan',
                'price' => 9.99
            ],
            [
                'country_name' => 'فلسطين - الضفة الغربية',
                'country_code' => 'westBank',
                'price' => 12.99
            ],
            [
                'country_name' => 'فلسطين - القدس',
                'country_code' => 'jerusalem',
                'price' => 14.99
            ],
            [
                'country_name' => 'فلسطين - الداخل',
                'country_code' => 'occupied',
                'price' => 16.99
            ]
        ];

        foreach ($countries as $country) {
            CountryPricing::updateOrCreate(
                ['country_code' => $country['country_code']],
                $country
            );
        }
    }
}
