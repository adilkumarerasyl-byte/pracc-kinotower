<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Мужской', 'Женский'] as $name) {
            DB::table('genders')->updateOrInsert(['name' => $name]);
        }
    }
}
