<?php

namespace Tests\Feature\Api;

use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_profile_show_update_and_soft_delete(): void
    {
        $gender1 = Gender::factory()->create(['name' => 'Мужской']);
        $gender2 = Gender::factory()->create(['name' => 'Женский']);

        $user = User::factory()->create([
            'fio' => 'Алексей Соколов',
            'email' => 'alex@example.com',
            'birthday' => '1990-01-20',
            'gender_id' => $gender1->id,
        ]);

        Review::factory()->count(2)->create(['user_id' => $user->id]);
        Rating::factory()->count(3)->create(['user_id' => $user->id]);

        // Unauthenticated
        $this->getJson("/api/v1/users/{$user->id}")->assertStatus(401);

        $token = $user->createToken('api')->plainTextToken;
        $headers = ['Authorization' => "Bearer {$token}"];

        // Show profile
        $this->withHeaders($headers)
            ->getJson("/api/v1/users/{$user->id}")
            ->assertOk()
            ->assertExactJson([
                'id' => $user->id,
                'fio' => 'Алексей Соколов',
                'email' => 'alex@example.com',
                'birthday' => '1990-01-20',
                'gender' => ['id' => $gender1->id, 'name' => 'Мужской'],
                'reviewCount' => 2,
                'ratingCount' => 3,
            ]);

        // 404 for unknown user
        $this->withHeaders($headers)
            ->getJson('/api/v1/users/99999')
            ->assertStatus(404)
            ->assertExactJson(['message' => 'User not found']);

        // Update current user
        $this->withHeaders($headers)
            ->putJson('/api/v1/users', [
                'fio' => 'Алексей Обновлённый',
                'email' => 'alex@example.com',
                'birthday' => '1991-02-21',
                'gender_id' => $gender2->id,
            ])
            ->assertOk()
            ->assertExactJson(['status' => 'success']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'fio' => 'Алексей Обновлённый',
            'gender_id' => $gender2->id,
        ]);

        // Soft delete current user
        $this->withHeaders($headers)
            ->deleteJson('/api/v1/users')
            ->assertNoContent();

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    public function test_user_reviews_crud_and_errors(): void
    {
        $user = User::factory()->create();
        $film = Film::factory()->create(['name' => 'Матрица']);
        $token = $user->createToken('api')->plainTextToken;
        $headers = ['Authorization' => "Bearer {$token}"];

        // Validation failure
        $this->withHeaders($headers)
            ->postJson("/api/v1/users/{$user->id}/reviews", [
                'film_id' => 99999,
                'message' => 'abc',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['film_id', 'message']);

        // Create review
        $createResp = $this->withHeaders($headers)
            ->postJson("/api/v1/users/{$user->id}/reviews", [
                'film_id' => $film->id,
                'message' => 'Потрясающий фильм!',
            ]);

        $createResp->assertCreated()
            ->assertJson([
                'film' => ['id' => $film->id, 'name' => 'Матрица'],
                'message' => 'Потрясающий фильм!',
                'is_approved' => 0,
            ]);

        $reviewId = $createResp->json('id');

        // List user reviews
        $this->withHeaders($headers)
            ->getJson("/api/v1/users/{$user->id}/reviews")
            ->assertOk()
            ->assertJsonCount(1, 'reviews')
            ->assertJsonPath('reviews.0.id', $reviewId);

        // 404 when user does not exist
        $this->withHeaders($headers)
            ->getJson('/api/v1/users/99999/reviews')
            ->assertStatus(404)
            ->assertExactJson(['message' => 'User not found']);

        $this->withHeaders($headers)
            ->deleteJson('/api/v1/users/99999/reviews/'.$reviewId)
            ->assertStatus(404)
            ->assertExactJson(['message' => 'User not found']);

        // 404 when review does not exist
        $this->withHeaders($headers)
            ->deleteJson("/api/v1/users/{$user->id}/reviews/99999")
            ->assertStatus(404)
            ->assertExactJson(['message' => 'Review not found']);

        // Delete review
        $this->withHeaders($headers)
            ->deleteJson("/api/v1/users/{$user->id}/reviews/{$reviewId}")
            ->assertNoContent();

        $this->assertSoftDeleted('reviews', ['id' => $reviewId]);
    }

    public function test_user_ratings_crud_duplicate_and_errors(): void
    {
        $user = User::factory()->create();
        $film = Film::factory()->create(['name' => 'Начало']);
        $token = $user->createToken('api')->plainTextToken;
        $headers = ['Authorization' => "Bearer {$token}"];

        // Validation failure
        $this->withHeaders($headers)
            ->postJson("/api/v1/users/{$user->id}/ratings", [
                'film_id' => $film->id,
                'ball' => 6,
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['ball']);

        // Create rating
        $createResp = $this->withHeaders($headers)
            ->postJson("/api/v1/users/{$user->id}/ratings", [
                'film_id' => $film->id,
                'ball' => 5,
            ]);

        $createResp->assertCreated()
            ->assertJson([
                'film' => ['id' => $film->id, 'name' => 'Начало'],
                'score' => 5,
            ]);

        $ratingId = $createResp->json('id');

        // Duplicate rating returns 401 Score exist
        $this->withHeaders($headers)
            ->postJson("/api/v1/users/{$user->id}/ratings", [
                'film_id' => $film->id,
                'ball' => 4,
            ])
            ->assertStatus(401)
            ->assertExactJson([
                'status' => 'invalid',
                'message' => 'Score exist',
            ]);

        // List user ratings
        $this->withHeaders($headers)
            ->getJson("/api/v1/users/{$user->id}/ratings")
            ->assertOk()
            ->assertJsonCount(1, 'ratings')
            ->assertJsonPath('ratings.0.id', $ratingId)
            ->assertJsonPath('ratings.0.score', 5);

        // 404 when user does not exist
        $this->withHeaders($headers)
            ->getJson('/api/v1/users/99999/ratings')
            ->assertStatus(404)
            ->assertExactJson(['message' => 'User not found']);

        $this->withHeaders($headers)
            ->deleteJson('/api/v1/users/99999/ratings/'.$ratingId)
            ->assertStatus(404)
            ->assertExactJson(['message' => 'User not found']);

        // 404 when rating does not exist
        $this->withHeaders($headers)
            ->deleteJson("/api/v1/users/{$user->id}/ratings/99999")
            ->assertStatus(404)
            ->assertExactJson(['message' => 'Rating not found']);

        // Delete rating
        $this->withHeaders($headers)
            ->deleteJson("/api/v1/users/{$user->id}/ratings/{$ratingId}")
            ->assertNoContent();

        $this->assertDatabaseMissing('ratings', ['id' => $ratingId]);
    }
}
