<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewFilmController extends Controller
{
    public function index(Request $request): View
    {
        $filmId = $request->query('film_id');
        $isApproved = $request->query('is_approved');

        $reviews = Review::query()
            ->with(['film', 'user' => fn ($q) => $q->withTrashed()])
            ->when($filmId, fn ($q) => $q->where('film_id', $filmId))
            ->when($isApproved !== null && $isApproved !== '', fn ($q) => $q->where('is_approved', (int) $isApproved))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'films' => Film::orderBy('name')->get(),
            'filmId' => $filmId,
            'isApproved' => $isApproved,
        ]);
    }

    public function approved(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => 1]);

        return redirect()->back()->with('success', 'Отзыв одобрен.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->back()->with('success', 'Отзыв удалён.');
    }
}
