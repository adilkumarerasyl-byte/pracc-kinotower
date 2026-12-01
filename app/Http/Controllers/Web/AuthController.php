<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Gender;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the user registration form.
     */
    public function showRegister(): View
    {
        return view('auth.register', [
            'genders' => Gender::query()->orderBy('id')->get(),
        ]);
    }

    /**
     * Register a new user and log them in.
     */
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'string', 'email', 'min:4', 'max:50', 'unique:users,email'],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', 'exists:genders,id'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [], [
            'fio' => 'ФИО',
            'email' => 'Email',
            'birthday' => 'Дата рождения',
            'gender_id' => 'Пол',
            'password' => 'Пароль',
        ]);

        $user = User::create([
            'fio' => $data['fio'],
            'email' => $data['email'],
            'birthday' => $data['birthday'],
            'gender_id' => $data['gender_id'],
            'password' => $data['password'],
        ]);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('profile')
            ->with('success', 'Регистрация прошла успешно.');
    }

    /**
     * Show the user login form.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate a user.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [], [
            'email' => 'Email',
            'password' => 'Пароль',
        ]);

        if (! Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Неверный email или пароль.'])
                ->onlyInput('email', 'remember');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('profile'));
    }

    /**
     * Show the authenticated user's profile.
     */
    public function profile(): View
    {
        $user = Auth::guard('web')->user();
        $user->load('gender');

        return view('auth.profile', [
            'user' => $user,
        ]);
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
