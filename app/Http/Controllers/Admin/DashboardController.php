<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'films' => Film::count(),
            'users' => User::count(),
            'reviews' => Review::count(),
            'pendingReviews' => Review::where('is_approved', 0)->count(),
            'ratings' => Rating::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
