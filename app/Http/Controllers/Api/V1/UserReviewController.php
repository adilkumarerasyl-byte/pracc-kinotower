<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserReviewController extends Controller
{
    public function index(int $user_id): JsonResponse
    {
        $user = User::find($user_id);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $reviews = $user->reviews()
            ->with(['film' => fn ($q) => $q->withTrashed()])
            ->orderByDesc('id')
            ->get()
            ->map(fn (Review $review) => [
                'id' => $review->id,
                'film' => $review->film ? [
                    'id' => $review->film->id,
                    'name' => $review->film->name,
                ] : null,
                'message' => $review->message,
                'is_approved' => (int) $review->is_approved,
                'created_at' => $review->created_at?->utc()->format('Y-m-d\TH:i:s.v\Z'),
            ])
            ->values();

        return response()->json([
            'reviews' => $reviews,
        ]);
    }

    public function store(Request $request, int $user_id): JsonResponse
    {
        $user = User::find($user_id);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $data = $request->validate([
            'film_id' => [
                'required', 'integer',
                Rule::exists('films', 'id')->whereNull('deleted_at'),
            ],
            'message' => ['required', 'string', 'min:4', 'max:1024'],
        ]);

        $review = Review::create([
            'film_id' => $data['film_id'],
            'user_id' => $user->id,
            'message' => $data['message'],
            'is_approved' => 0,
        ]);

        $review->load('film');

        return response()->json([
            'id' => $review->id,
            'film' => [
                'id' => $review->film->id,
                'name' => $review->film->name,
            ],
            'message' => $review->message,
            'is_approved' => 0,
            'created_at' => $review->created_at?->utc()->format('Y-m-d\TH:i:s.v\Z'),
        ], 201);
    }

    public function destroy(int $user_id, int $id): JsonResponse|Response
    {
        $user = User::find($user_id);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $review = Review::where('user_id', $user->id)->where('id', $id)->first();

        if (! $review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        $review->delete();

        return response()->noContent();
    }
}
