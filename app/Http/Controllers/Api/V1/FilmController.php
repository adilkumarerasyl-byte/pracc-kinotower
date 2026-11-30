<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->query('page', 1));
        $size = max(1, (int) $request->query('size', 10));

        $sortBy = $request->query('sortBy', 'name');
        if (! in_array($sortBy, ['name', 'year', 'rating'], true)) {
            $sortBy = 'name';
        }

        $sortDir = strtolower((string) $request->query('sortDir', 'asc'));
        if (! in_array($sortDir, ['asc', 'desc'], true)) {
            $sortDir = 'asc';
        }

        // 0 (the default per spec) means "no filter".
        $category = (int) $request->query('category', 0);
        $country = (int) $request->query('country', 0);
        $search = $request->query('search');

        $query = Film::query()
            ->with(['country', 'categories'])
            ->withCount(['reviews as review_count' => fn ($q) => $q->where('is_approved', 1)])
            ->withAvg('ratings as rating_avg', 'ball')
            ->when($category > 0, function ($q) use ($category) {
                $q->whereHas('categories', fn ($c) => $c->where('categories.id', $category));
            })
            ->when($country > 0, function ($q) use ($country) {
                $q->where('country_id', $country);
            })
            ->when($search !== null && $search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });

        if ($sortBy === 'year') {
            $query->orderBy('year_of_issue', $sortDir);
        } elseif ($sortBy === 'rating') {
            $query->orderBy('rating_avg', $sortDir);
        } else {
            $query->orderBy('name', $sortDir);
        }
        $query->orderBy('films.id');

        $total = (clone $query)->count();

        $films = $query
            ->skip(($page - 1) * $size)
            ->take($size)
            ->get()
            ->map(fn (Film $film) => $this->formatFilm($film))
            ->values();

        return response()->json([
            'page' => $page,
            // Actual page size: less than or equal to the requested size.
            'size' => $films->count(),
            'total' => $total,
            'films' => $films,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $film = Film::query()
            ->with(['country', 'categories'])
            ->withCount(['reviews as review_count' => fn ($q) => $q->where('is_approved', 1)])
            ->withAvg('ratings as rating_avg', 'ball')
            ->find($id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json($this->formatFilm($film));
    }

    public function reviews(int $film_id): JsonResponse
    {
        $film = Film::find($film_id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $reviews = $film->reviews()
            ->where('is_approved', 1)
            ->with(['user' => fn ($q) => $q->withTrashed()])
            ->orderByDesc('id')
            ->get()
            ->map(fn ($review) => [
                'id' => $review->id,
                'user' => [
                    'id' => $review->user?->id,
                    'fio' => $review->user?->fio,
                ],
                'message' => $review->message,
                'created_at' => $review->created_at?->utc()->format('Y-m-d\TH:i:s.v\Z'),
            ])
            ->values();

        return response()->json([
            'reviews' => $reviews,
        ]);
    }

    private function formatFilm(Film $film): array
    {
        return [
            'id' => $film->id,
            'name' => $film->name,
            'duration' => (int) $film->duration,
            'year_of_issue' => (int) $film->year_of_issue,
            'age' => (int) $film->age,
            'link_img' => $film->link_img,
            'link_kinopoisk' => $film->link_kinopoisk,
            'link_video' => $film->link_video,
            'created_at' => $film->created_at?->utc()->format('Y-m-d\TH:i:s.v\Z'),
            'country' => $film->country ? [
                'id' => $film->country->id,
                'name' => $film->country->name,
            ] : null,
            'categories' => $film->categories->map(fn ($cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
            ])->values()->all(),
            'ratingAvg' => $film->rating_avg !== null ? round((float) $film->rating_avg, 2) : 0,
            'reviewCount' => (int) ($film->review_count ?? 0),
        ];
    }
}
