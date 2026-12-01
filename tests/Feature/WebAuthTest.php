<?php

namespace Tests\Feature;

use App\Models\Gender;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_registration_login_and_logout_flow(): void
    {
        $gender = Gender::create(['name' => 'Мужской']);

        $this->get('/profile')->assertRedirect('/login');
        $this->get('/register')->assertOk()->assertSee('Регистрация нового пользователя');

        $this->post('/register', [
            'fio' => 'Иван Иванов',
            'email' => 'ivan@example.com',
            'birthday' => '1999-05-12',
            'gender_id' => $gender->id,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/profile');

        $user = User::where('email', 'ivan@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user, 'web');
        $this->get('/profile')->assertOk()->assertSee('Иван Иванов');

        // Authenticated user visiting guest page redirects to profile
        $this->get('/register')->assertRedirect('/profile');

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest('web');

        // Login with wrong password fails
        $this->post('/login', [
            'email' => 'ivan@example.com',
            'password' => 'wrong',
        ])->assertSessionHasErrors('email');

        // Login with valid credentials succeeds
        $this->post('/login', [
            'email' => 'ivan@example.com',
            'password' => 'secret123',
        ])->assertRedirect('/profile');

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_user_registration_validates_duplicate_email_and_password_confirmation(): void
    {
        $gender = Gender::create(['name' => 'Женский']);
        User::factory()->create(['email' => 'taken@example.com', 'gender_id' => $gender->id]);

        $this->post('/register', [
            'fio' => 'Мария',
            'email' => 'taken@example.com',
            'birthday' => '2000-01-01',
            'gender_id' => $gender->id,
            'password' => 'secret123',
            'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors(['email', 'password']);
    }
}
