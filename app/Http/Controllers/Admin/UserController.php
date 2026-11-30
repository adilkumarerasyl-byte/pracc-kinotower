<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'active');

        $query = User::query()
            ->with('gender')
            ->withCount(['reviews', 'ratings']);

        if ($status === 'all' || $request->boolean('with_trashed')) {
            $query->withTrashed();
        } elseif ($status === 'trashed' || $request->boolean('only_trashed')) {
            $query->onlyTrashed();
        }

        $users = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'status' => $status,
        ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->back()->with('success', 'Пользователь удалён.');
    }

    public function restore(int $id): RedirectResponse
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->back()->with('success', 'Пользователь восстановлен.');
    }
}
