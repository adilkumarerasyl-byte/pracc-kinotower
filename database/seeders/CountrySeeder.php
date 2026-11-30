<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            'Россия', 'США', 'Великобритания', 'Франция', 'Германия',
            'Италия', 'Испания', 'Япония', 'Южная Корея', 'Китай',
            'Индия', 'Канада', 'Австралия', 'Казахстан', 'СССР',
        ];

        foreach ($countries as $name) {
            DB::table('countries')->updateOrInsert(['name' => $name]);
        }
    }
}
