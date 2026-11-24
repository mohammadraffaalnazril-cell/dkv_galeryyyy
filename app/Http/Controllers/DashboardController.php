<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Work;
use App\Models\Like;
use App\Models\WorkView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalKarya = Work::published()->count();
        $totalLikes = Like::count();
        $totalViews = WorkView::count();

        $categories = Category::withCount(['works' => function ($q) {
            $q->published();
        }])->get();

        $latestWorks = Work::published()
            ->with(['user', 'category'])
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'user', 'totalKarya', 'totalLikes', 'totalViews', 'categories', 'latestWorks'
        ));
    }
}
