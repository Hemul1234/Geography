<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            [
                'name' => 'Austria',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Belgium',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Czech Republic',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'France',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Germany',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Italy',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Netherlands',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Poland',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Spain',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Switzerland',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('countries')->insert($countries);
    }
}
