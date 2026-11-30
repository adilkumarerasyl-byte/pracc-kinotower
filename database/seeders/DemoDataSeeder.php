<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (Film::count() > 0) {
            return;
        }

        $us = Country::where('name', 'США')->first() ?? Country::first();
        $ru = Country::where('name', 'Россия')->first() ?? Country::first();
        $uk = Country::where('name', 'Великобритания')->first() ?? Country::first();

        $sciFi = Category::where('name', 'Фантастика')->first();
        $action = Category::where('name', 'Боевик')->first();
        $drama = Category::where('name', 'Драма')->first();
        $thriller = Category::where('name', 'Триллер')->first();

        $filmsData = [
            [
                'name' => 'Интерстеллар',
                'country_id' => $us->id,
                'duration' => 169,
                'year_of_issue' => 2014,
                'age' => 16,
                'link_img' => 'https://placehold.co/300x450/1e293b/ffffff?text=Interstellar',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/258687/',
                'link_video' => 'https://video.kinotower.loc/interstellar.mp4',
                'categories' => array_filter([$sciFi?->id, $drama?->id]),
            ],
            [
                'name' => 'Начало',
                'country_id' => $us->id,
                'duration' => 148,
                'year_of_issue' => 2010,
                'age' => 12,
                'link_img' => 'https://placehold.co/300x450/0f172a/ffffff?text=Inception',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/447301/',
                'link_video' => 'https://video.kinotower.loc/inception.mp4',
                'categories' => array_filter([$sciFi?->id, $action?->id, $thriller?->id]),
            ],
            [
                'name' => 'Джентльмены',
                'country_id' => $uk->id,
                'duration' => 113,
                'year_of_issue' => 2019,
                'age' => 18,
                'link_img' => 'https://placehold.co/300x450/334155/ffffff?text=The+Gentlemen',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/1143242/',
                'link_video' => 'https://video.kinotower.loc/gentlemen.mp4',
                'categories' => array_filter([$action?->id]),
            ],
            [
                'name' => 'Вызов',
                'country_id' => $ru->id,
                'duration' => 164,
                'year_of_issue' => 2023,
                'age' => 12,
                'link_img' => 'https://placehold.co/300x450/1d4ed8/ffffff?text=Vyzov',
                'link_kinopoisk' => 'https://www.kinopoisk.ru/film/4308619/',
                'link_video' => 'https://video.kinotower.loc/vyzov.mp4',
                'categories' => array_filter([$drama?->id]),
            ],
        ];

        $films = [];
        foreach ($filmsData as $item) {
            $cats = $item['categories'];
            unset($item['categories']);
            $film = Film::create($item);
            if ($cats) {
                $film->categories()->sync($cats);
            }
            $films[] = $film;
        }

        $male = Gender::where('name', 'Мужской')->first() ?? Gender::first();
        $female = Gender::where('name', 'Женский')->first() ?? Gender::first();

        $user1 = User::firstOrCreate(
            ['email' => 'user1@kinotower.loc'],
            [
                'fio' => 'Алексей Иванов',
                'birthday' => '1995-04-12',
                'gender_id' => $male->id,
                'password' => Hash::make('password'),
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'user2@kinotower.loc'],
            [
                'fio' => 'Мария Смирнова',
                'birthday' => '1998-09-23',
                'gender_id' => $female->id,
                'password' => Hash::make('password'),
            ]
        );

        Review::create([
            'film_id' => $films[0]->id,
            'user_id' => $user1->id,
            'message' => 'Шедевр научной фантастики! Музыка Ханса Циммера великолепна.',
            'is_approved' => 1,
        ]);

        Review::create([
            'film_id' => $films[1]->id,
            'user_id' => $user2->id,
            'message' => 'Захватывающий сюжет, пересматриваю уже третий раз!',
            'is_approved' => 0,
        ]);

        Rating::create([
            'film_id' => $films[0]->id,
            'user_id' => $user1->id,
            'ball' => 5,
        ]);

        Rating::create([
            'film_id' => $films[0]->id,
            'user_id' => $user2->id,
            'ball' => 5,
        ]);

        Rating::create([
            'film_id' => $films[1]->id,
            'user_id' => $user1->id,
            'ball' => 4,
        ]);
    }
}
