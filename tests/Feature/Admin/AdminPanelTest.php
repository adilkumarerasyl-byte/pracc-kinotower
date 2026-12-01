<?php

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_auth_flow(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Kinotower');

        $admin = Admin::factory()->create(['email' => 'admin@kinotower.loc']);

        $this->post('/admin/login', [
            'email' => 'admin@kinotower.loc',
            'password' => 'wrong',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => 'admin@kinotower.loc',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->get('/admin')->assertOk()->assertSee('Фильмов');

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest('admin');
    }

    public function test_admin_crud_and_moderation_sections(): void
    {
        $this->actingAs(Admin::factory()->create(), 'admin');

        // Countries CRUD
        $this->get('/admin/countries')->assertOk();
        $this->get('/admin/countries/create')->assertOk();
        $this->post('/admin/countries', ['name' => 'Франция'])->assertRedirect('/admin/countries');
        $country = Country::where('name', 'Франция')->firstOrFail();
        $this->get("/admin/countries/{$country->id}/edit")->assertOk();
        $this->put("/admin/countries/{$country->id}", ['name' => 'Франция (обн.)'])->assertRedirect('/admin/countries');

        // Categories CRUD
        $this->get('/admin/categories')->assertOk();
        $this->get('/admin/categories/create')->assertOk();
        $this->post('/admin/categories', ['name' => 'Фантастика'])->assertRedirect('/admin/categories');
        $parentCat = Category::where('name', 'Фантастика')->firstOrFail();
        $this->post('/admin/categories', ['name' => 'Киберпанк', 'parent_id' => $parentCat->id])->assertRedirect('/admin/categories');
        $childCat = Category::where('name', 'Киберпанк')->firstOrFail();
        $this->get("/admin/categories/{$childCat->id}/edit")->assertOk();

        // Films CRUD + film categories
        $this->get('/admin/films')->assertOk();
        $this->get('/admin/films/create')->assertOk();
        $this->post('/admin/films', [
            'name' => 'Бегущий по лезвию',
            'country_id' => $country->id,
            'duration' => 117,
            'year_of_issue' => 1982,
            'age' => 16,
            'link_img' => 'https://example.com/poster.jpg',
            'link_kinopoisk' => 'https://www.kinopoisk.ru/film/403/',
            'link_video' => 'https://example.com/video.mp4',
        ])->assertRedirect();

        $film = Film::where('name', 'Бегущий по лезвию')->firstOrFail();
        $this->get("/admin/films/{$film->id}")->assertOk();
        $this->get("/admin/films/{$film->id}/edit")->assertOk();

        // Attach & detach film categories
        $this->get("/admin/films/{$film->id}/categories")->assertOk();
        $this->get("/admin/films/{$film->id}/categories/create")->assertOk();
        $this->post("/admin/films/{$film->id}/categories", ['category_id' => $childCat->id])
            ->assertRedirect("/admin/films/{$film->id}/categories");
        $this->assertDatabaseHas('category_films', ['film_id' => $film->id, 'category_id' => $childCat->id]);

        $this->get("/admin/films?country_id={$country->id}&category_id={$childCat->id}")->assertOk()->assertSee('Бегущий по лезвию');

        $this->delete("/admin/films/{$film->id}/categories/{$childCat->id}")
            ->assertRedirect("/admin/films/{$film->id}/categories");
        $this->assertDatabaseMissing('category_films', ['film_id' => $film->id, 'category_id' => $childCat->id]);

        // Users soft delete & restore
        $user = User::factory()->create(['fio' => 'Тестовый Пользователь']);
        $this->get('/admin/users')->assertOk()->assertSee('Тестовый Пользователь');
        $this->delete("/admin/users/{$user->id}")->assertRedirect();
        $this->assertSoftDeleted('users', ['id' => $user->id]);

        $this->get('/admin/users?status=trashed')->assertOk()->assertSee('Тестовый Пользователь');
        $this->get('/admin/users?status=all')->assertOk()->assertSee('Тестовый Пользователь');

        $this->post("/admin/users/{$user->id}/restore")->assertRedirect();
        $this->assertNotSoftDeleted('users', ['id' => $user->id]);

        // Reviews approve & delete
        $review = Review::factory()->create(['film_id' => $film->id, 'user_id' => $user->id, 'is_approved' => 0]);
        $this->get("/admin/reviews?film_id={$film->id}")->assertOk();
        $this->post("/admin/reviews/{$review->id}/approved")->assertRedirect();
        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'is_approved' => 1]);
        $this->delete("/admin/reviews/{$review->id}")->assertRedirect();
        $this->assertSoftDeleted('reviews', ['id' => $review->id]);

        // Ratings list & delete
        $rating = Rating::factory()->create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => 5]);
        $this->get("/admin/ratings?film_id={$film->id}")->assertOk();
        $this->delete("/admin/ratings/{$rating->id}")->assertRedirect();
        $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
    }

    public function test_admin_registration_flow(): void
    {
        $this->get('/admin/register')->assertOk()->assertSee('Регистрация нового администратора');

        $this->post('/admin/register', [
            'name' => 'Новый Админ',
            'email' => 'newadmin@kinotower.loc',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/admin');

        $admin = Admin::where('email', 'newadmin@kinotower.loc')->firstOrFail();
        $this->assertAuthenticatedAs($admin, 'admin');

        // Duplicate email validation
        $this->post('/admin/logout');
        $this->post('/admin/register', [
            'name' => 'Дубль',
            'email' => 'newadmin@kinotower.loc',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('email');
    }
}
