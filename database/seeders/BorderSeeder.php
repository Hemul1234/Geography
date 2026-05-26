<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BorderSeeder extends Seeder
{
    public function run(): void
    {
        $borders = [

            // Germany
            [
                'country_id' => 5,
                'neighbour_id' => 4,
                'border_length' => 451,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 5,
                'neighbour_id' => 8,
                'border_length' => 467,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 5,
                'neighbour_id' => 2,
                'border_length' => 133,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 5,
                'neighbour_id' => 7,
                'border_length' => 577,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 5,
                'neighbour_id' => 1,
                'border_length' => 801,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 5,
                'neighbour_id' => 3,
                'border_length' => 704,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 5,
                'neighbour_id' => 10,
                'border_length' => 348,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // France
            [
                'country_id' => 4,
                'neighbour_id' => 5,
                'border_length' => 451,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 4,
                'neighbour_id' => 2,
                'border_length' => 620,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 4,
                'neighbour_id' => 9,
                'border_length' => 623,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 4,
                'neighbour_id' => 6,
                'border_length' => 515,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 4,
                'neighbour_id' => 10,
                'border_length' => 573,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Poland
            [
                'country_id' => 8,
                'neighbour_id' => 5,
                'border_length' => 467,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 8,
                'neighbour_id' => 3,
                'border_length' => 796,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Belgium
            [
                'country_id' => 2,
                'neighbour_id' => 5,
                'border_length' => 133,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 2,
                'neighbour_id' => 4,
                'border_length' => 620,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 2,
                'neighbour_id' => 7,
                'border_length' => 450,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Netherlands
            [
                'country_id' => 7,
                'neighbour_id' => 5,
                'border_length' => 577,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 7,
                'neighbour_id' => 2,
                'border_length' => 450,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Austria
            [
                'country_id' => 1,
                'neighbour_id' => 5,
                'border_length' => 801,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 1,
                'neighbour_id' => 6,
                'border_length' => 430,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 1,
                'neighbour_id' => 3,
                'border_length' => 402,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Czech Republic
            [
                'country_id' => 3,
                'neighbour_id' => 5,
                'border_length' => 704,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 3,
                'neighbour_id' => 8,
                'border_length' => 796,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 3,
                'neighbour_id' => 1,
                'border_length' => 402,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Switzerland
            [
                'country_id' => 10,
                'neighbour_id' => 5,
                'border_length' => 348,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 10,
                'neighbour_id' => 4,
                'border_length' => 573,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 10,
                'neighbour_id' => 6,
                'border_length' => 744,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Italy
            [
                'country_id' => 6,
                'neighbour_id' => 4,
                'border_length' => 515,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 6,
                'neighbour_id' => 1,
                'border_length' => 430,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'country_id' => 6,
                'neighbour_id' => 10,
                'border_length' => 744,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Spain
            [
                'country_id' => 9,
                'neighbour_id' => 4,
                'border_length' => 623,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('borders')->insert($borders);
    }
}
