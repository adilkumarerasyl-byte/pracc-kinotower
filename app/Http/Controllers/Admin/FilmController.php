<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FilmController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'country_id' => ['nullable', 'integer'],
            'category_id' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $films = Film::query()
            ->with(['country', 'categories'])
            ->withCount('reviews')
            ->withAvg('ratings', 'ball')
            ->when($filters['country_id'] ?? null, fn ($q, $countryId) => $q->where('country_id', $countryId))
            ->when($filters['category_id'] ?? null, fn ($q, $categoryId) => $q->whereHas(
                'categories', fn ($c) => $c->where('categories.id', $categoryId)
            ))
            ->when($filters['search'] ?? null, fn ($q, $search) => $q->where('name', 'like', "%{$search}%"))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.films.index', [
            'films' => $films,
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.films.form', [
            'film' => new Film(),
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $film = Film::create($this->validated($request));

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм добавлен.');
    }

    public function show(Film $film): View
    {
        $film->load(['country', 'categories'])
            ->loadCount(['reviews', 'ratings'])
            ->loadAvg('ratings', 'ball');

        return view('admin.films.show', compact('film'));
    }

    public function edit(Film $film): View
    {
        return view('admin.films.form', [
            'film' => $film,
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Film $film): RedirectResponse
    {
        $film->update($this->validated($request));

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм обновлён.');
    }

    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Фильм удалён.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'year_of_issue' => ['required', 'integer', 'min:1901', 'max:'.(now()->year + 10)],
            'age' => ['required', 'integer', 'min:0', 'max:21'],
            'link_img' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/)/i'],
            'link_kinopoisk' => ['nullable', 'url', 'max:255'],
            'link_video' => ['required', 'url', 'max:255'],
        ], [], [
            'name' => 'Название',
            'country_id' => 'Страна',
            'duration' => 'Длительность',
            'year_of_issue' => 'Год выпуска',
            'age' => 'Возрастное ограничение',
            'link_img' => 'Ссылка на постер',
            'link_kinopoisk' => 'Ссылка на Кинопоиск',
            'link_video' => 'Ссылка на видео',
        ]);
    }
}
