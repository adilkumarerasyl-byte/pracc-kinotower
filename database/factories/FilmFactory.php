<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\Film;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Film>
 */
class FilmFactory extends Factory
{
    protected $model = Film::class;

    public function definition(): array
    {
        return [
            'name' => mb_substr(rtrim(fake()->sentence(3), '.'), 0, 150),
            'country_id' => Country::factory(),
            'duration' => fake()->numberBetween(70, 200),
            'year_of_issue' => fake()->numberBetween(1960, 2025),
            'age' => fake()->randomElement([0, 6, 12, 16, 18]),
            'link_img' => fake()->imageUrl(300, 450),
            'link_kinopoisk' => 'https://www.kinopoisk.ru/film/'.fake()->numberBetween(300, 999999).'/',
            'link_video' => 'https://video.kinotower.loc/'.fake()->uuid().'.mp4',
        ];
    }
}
