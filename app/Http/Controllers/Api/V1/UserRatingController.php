<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserRatingController extends Controller
{
    public function index(int $user_id): JsonResponse
    {
        $user = User::find($user_id);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $ratings = $user->ratings()
            ->with(['film' => fn ($q) => $q->withTrashed()])
            ->orderByDesc('id')
            ->get()
            ->map(fn (Rating $rating) => [
                'id' => $rating->id,
                'film' => $rating->film ? [
                    'id' => $rating->film->id,
                    'name' => $rating->film->name,
                ] : null,
                'score' => (int) $rating->ball,
                'created_at' => $rating->created_at?->utc()->format('Y-m-d\TH:i:s.v\Z'),
            ])
            ->values();

        return response()->json([
            'ratings' => $ratings,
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
            'ball' => ['required', 'integer', 'min:1', 'max:5'],
        ]);

        $exists = Rating::where('user_id', $user->id)
            ->where('film_id', $data['film_id'])
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Score exist',
            ], 401);
        }

        $rating = Rating::create([
            'film_id' => $data['film_id'],
            'user_id' => $user->id,
            'ball' => $data['ball'],
        ]);

        $rating->load('film');

        return response()->json([
            'id' => $rating->id,
            'film' => [
                'id' => $rating->film->id,
                'name' => $rating->film->name,
            ],
            'score' => (int) $rating->ball,
            'created_at' => $rating->created_at?->utc()->format('Y-m-d\TH:i:s.v\Z'),
        ], 201);
    }

    public function destroy(int $user_id, int $id): JsonResponse|Response
    {
        $user = User::find($user_id);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $rating = Rating::where('user_id', $user->id)->where('id', $id)->first();

        if (! $rating) {
            return response()->json(['message' => 'Rating not found'], 404);
        }

        $rating->delete();

        return response()->noContent();
    }
}
