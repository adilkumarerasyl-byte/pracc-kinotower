<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatingFilmController extends Controller
{
    public function index(Request $request): View
    {
        $filmId = $request->query('film_id');

        $ratings = Rating::query()
            ->with(['film', 'user' => fn ($q) => $q->withTrashed()])
            ->when($filmId, fn ($q) => $q->where('film_id', $filmId))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.ratings.index', [
            'ratings' => $ratings,
            'films' => Film::orderBy('name')->get(),
            'filmId' => $filmId,
        ]);
    }

    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return redirect()->back()->with('success', 'Оценка удалена.');
    }
}
