<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryFilmController extends Controller
{
    /**
     * List of the film's genres.
     */
    public function index(Film $film): View
    {
        $film->load(['categories' => fn ($q) => $q->with('parent')->orderBy('name')]);

        return view('admin.films.categories.index', [
            'film' => $film,
            'available' => $this->availableCategories($film),
        ]);
    }

    /**
     * Form for attaching a genre to the film.
     */
    public function create(Film $film): View
    {
        return view('admin.films.categories.create', [
            'film' => $film,
            'available' => $this->availableCategories($film),
        ]);
    }

    /**
     * Attach a genre to the film.
     */
    public function store(Request $request, Film $film): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => [
                'required', 'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::unique('category_films', 'category_id')->where('film_id', $film->id),
            ],
        ], [
            'category_id.unique' => 'Этот жанр уже привязан к фильму.',
        ], [
            'category_id' => 'Жанр',
        ]);

        $film->categories()->attach($data['category_id']);

        return redirect()
            ->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр добавлен к фильму.');
    }

    /**
     * Detach a genre from the film.
     */
    public function destroy(Film $film, Category $category): RedirectResponse
    {
        $film->categories()->detach($category->id);

        return redirect()
            ->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр удалён из фильма.');
    }

    private function availableCategories(Film $film)
    {
        return Category::whereNotIn('id', $film->categories()->pluck('categories.id'))
            ->orderBy('name')
            ->get();
    }
}
