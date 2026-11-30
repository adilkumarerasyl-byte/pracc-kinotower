<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_films_with_pagination_sorting_and_filters(): void
    {
        $countryRu = Country::factory()->create(['name' => 'Россия']);
        $countryUs = Country::factory()->create(['name' => 'США']);
        $catDrama = Category::factory()->create(['name' => 'Драма']);
        $catSciFi = Category::factory()->create(['name' => 'Фантастика']);

        $film1 = Film::factory()->create([
            'name' => 'Alpha Film',
            'country_id' => $countryUs->id,
            'year_of_issue' => 2020,
        ]);
        $film1->categories()->attach($catSciFi->id);

        $film2 = Film::factory()->create([
            'name' => 'Beta Film',
            'country_id' => $countryRu->id,
            'year_of_issue' => 2024,
        ]);
        $film2->categories()->attach($catDrama->id);

        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Rating::factory()->create(['film_id' => $film1->id, 'user_id' => $user1->id, 'ball' => 5]);
        Rating::factory()->create(['film_id' => $film1->id, 'user_id' => $user2->id, 'ball' => 4]);
        Rating::factory()->create(['film_id' => $film2->id, 'user_id' => $user1->id, 'ball' => 2]);

        Review::factory()->approved()->create(['film_id' => $film1->id, 'user_id' => $user1->id]);
        Review::factory()->create(['film_id' => $film1->id, 'user_id' => $user2->id, 'is_approved' => 0]);

        // Default list
        $response = $this->getJson('/api/v1/films');
        $response->assertOk()
            ->assertJson([
                'page' => 1,
                'size' => 2,
                'total' => 2,
            ])
            ->assertJsonPath('films.0.name', 'Alpha Film')
            ->assertJsonPath('films.0.ratingAvg', 4.5)
            ->assertJsonPath('films.0.reviewCount', 1);

        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/',
            $response->json('films.0.created_at')
        );

        // Pagination
        $this->getJson('/api/v1/films?page=2&size=1')
            ->assertOk()
            ->assertJson([
                'page' => 2,
                'size' => 1,
                'total' => 2,
            ])
            ->assertJsonCount(1, 'films')
            ->assertJsonPath('films.0.name', 'Beta Film');

        // Sort by year desc
        $this->getJson('/api/v1/films?sortBy=year&sortDir=desc')
            ->assertOk()
            ->assertJsonPath('films.0.name', 'Beta Film')
            ->assertJsonPath('films.1.name', 'Alpha Film');

        // Sort by rating desc
        $this->getJson('/api/v1/films?sortBy=rating&sortDir=desc')
            ->assertOk()
            ->assertJsonPath('films.0.name', 'Alpha Film')
            ->assertJsonPath('films.1.name', 'Beta Film');

        // Filter by country, category, search
        $this->getJson('/api/v1/films?country='.$countryRu->id)
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.id', $film2->id);

        $this->getJson('/api/v1/films?category='.$catSciFi->id)
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.id', $film1->id);

        $this->getJson('/api/v1/films?search=Beta')
            ->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('films.0.id', $film2->id);

        // category=0 / country=0 are the spec defaults and mean "no filter"
        $this->getJson('/api/v1/films?category=0&country=0')
            ->assertOk()
            ->assertJsonPath('total', 2);

        // Page beyond the end: empty list, actual size 0
        $this->getJson('/api/v1/films?page=5&size=10')
            ->assertOk()
            ->assertJson(['page' => 5, 'size' => 0, 'total' => 2])
            ->assertJsonCount(0, 'films');
    }

    public function test_get_single_film_and_404(): void
    {
        $country = Country::factory()->create(['name' => 'США']);
        $category = Category::factory()->create(['name' => 'Боевик']);
        $film = Film::factory()->create([
            'name' => 'Interstellar',
            'country_id' => $country->id,
        ]);
        $film->categories()->attach($category->id);

        $this->getJson("/api/v1/films/{$film->id}")
            ->assertOk()
            ->assertJson([
                'id' => $film->id,
                'name' => 'Interstellar',
                'country' => ['id' => $country->id, 'name' => 'США'],
                'categories' => [['id' => $category->id, 'name' => 'Боевик']],
                'ratingAvg' => 0,
                'reviewCount' => 0,
            ]);

        $this->getJson('/api/v1/films/99999')
            ->assertStatus(404)
            ->assertExactJson(['message' => 'Film not found']);
    }

    public function test_get_categories_countries_genders(): void
    {
        $parent = Category::factory()->create(['name' => 'Фантастика']);
        $child = Category::factory()->childOf($parent)->create(['name' => 'Киберпанк']);
        $country = Country::factory()->create(['name' => 'Япония']);
        $gender = Gender::factory()->create(['name' => 'Мужской']);

        $film = Film::factory()->create(['country_id' => $country->id]);
        $film->categories()->attach([$parent->id, $child->id]);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonPath('categories.0', [
                'id' => $parent->id,
                'name' => 'Фантастика',
                'parentCategory' => null,
                'filmCount' => 1,
            ])
            ->assertJsonPath('categories.1', [
                'id' => $child->id,
                'name' => 'Киберпанк',
                'parentCategory' => ['id' => $parent->id, 'name' => 'Фантастика'],
                'filmCount' => 1,
            ]);

        $this->getJson('/api/v1/countries')
            ->assertOk()
            ->assertJsonPath('countries.0', [
                'id' => $country->id,
                'name' => 'Япония',
                'filmCount' => 1,
            ]);

        $this->getJson('/api/v1/genders')
            ->assertOk()
            ->assertJsonPath('genders.0', [
                'id' => $gender->id,
                'name' => 'Мужской',
            ]);
    }

    public function test_get_film_approved_reviews_and_404(): void
    {
        $film = Film::factory()->create();
        $user = User::factory()->create(['fio' => 'Иван Иванов']);

        $approved = Review::factory()->approved()->create([
            'film_id' => $film->id,
            'user_id' => $user->id,
            'message' => 'Отличный фильм!',
        ]);
        Review::factory()->create([
            'film_id' => $film->id,
            'user_id' => $user->id,
            'message' => 'Неодобренный отзыв',
            'is_approved' => 0,
        ]);

        $this->getJson("/api/v1/films/{$film->id}/reviews")
            ->assertOk()
            ->assertJsonCount(1, 'reviews')
            ->assertJsonPath('reviews.0.id', $approved->id)
            ->assertJsonPath('reviews.0.user', ['id' => $user->id, 'fio' => 'Иван Иванов'])
            ->assertJsonPath('reviews.0.message', 'Отличный фильм!');

        $this->getJson('/api/v1/films/99999/reviews')
            ->assertStatus(404)
            ->assertExactJson(['message' => 'Film not found']);
    }
}
