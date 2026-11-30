<?php

namespace Tests\Feature\Api;

use App\Models\Gender;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_signup_success_and_validation(): void
    {
        $gender = Gender::factory()->create(['name' => 'Мужской']);

        $response = $this->postJson('/api/v1/auth/signup', [
            'fio' => 'Иван Петров',
            'email' => 'ivan@example.com',
            'password' => 'secret123',
            'birthday' => '1995-05-15',
            'gender_id' => $gender->id,
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['status', 'token', 'id', 'fio'])
            ->assertJson([
                'status' => 'success',
                'fio' => 'Иван Петров',
            ]);

        $this->assertDatabaseHas('users', ['email' => 'ivan@example.com']);

        // Validation errors (duplicate email, short fio, invalid gender)
        $this->postJson('/api/v1/auth/signup', [
            'fio' => 'A',
            'email' => 'ivan@example.com',
            'password' => '123',
            'birthday' => 'not-a-date',
            'gender_id' => 999,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['fio', 'email', 'password', 'birthday', 'gender_id']);
    }

    public function test_signin_success_and_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'fio' => 'Анна Смирнова',
            'email' => 'anna@example.com',
            'password' => 'password123',
        ]);

        $this->postJson('/api/v1/auth/signin', [
            'email' => 'anna@example.com',
            'password' => 'wrongpass',
        ])->assertStatus(401)
            ->assertExactJson([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ]);

        $this->postJson('/api/v1/auth/signin', [
            'email' => 'anna@example.com',
            'password' => 'password123',
        ])->assertOk()
            ->assertJsonStructure(['status', 'token', 'id', 'fio'])
            ->assertJson([
                'status' => 'success',
                'id' => $user->id,
                'fio' => 'Анна Смирнова',
            ]);
    }

    public function test_signout_requires_auth_and_revokes_token(): void
    {
        $this->postJson('/api/v1/auth/signout')->assertStatus(401);

        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/auth/signout')
            ->assertOk()
            ->assertExactJson(['status' => 'success']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
