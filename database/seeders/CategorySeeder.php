<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            'Боевик' => ['Боевик-триллер', 'Военный боевик'],
            'Комедия' => ['Романтическая комедия', 'Чёрная комедия'],
            'Драма' => ['Историческая драма', 'Мелодрама'],
            'Фантастика' => ['Научная фантастика', 'Киберпанк'],
            'Ужасы' => [],
            'Триллер' => [],
            'Мультфильм' => ['Аниме'],
            'Документальный' => [],
            'Детектив' => [],
            'Приключения' => [],
        ];

        foreach ($tree as $parent => $children) {
            $parentId = $this->firstOrInsert($parent, null);

            foreach ($children as $child) {
                $this->firstOrInsert($child, $parentId);
            }
        }
    }

    private function firstOrInsert(string $name, ?int $parentId): int
    {
        $existing = DB::table('categories')->where('name', $name)->value('id');

        return $existing ?? DB::table('categories')->insertGetId([
            'name' => $name,
            'parent_id' => $parentId,
        ]);
    }
}
