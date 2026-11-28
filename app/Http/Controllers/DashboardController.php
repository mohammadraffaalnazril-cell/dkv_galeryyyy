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
            ->orderByDesc('is_featured')
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'user', 'totalKarya', 'totalLikes', 'totalViews', 'categories', 'latestWorks'
        ));
    }

    public function userDashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $myWorksCount = $user->works()->count();
        $myPublishedCount = $user->works()->published()->count();
        $myDraftCount = $user->works()->where('status', 'draft')->count();
        $myTotalLikes = $user->works()->sum('likes_count');
        $myTotalViews = $user->works()->sum('views_count');
        $myTotalDownloads = $user->works()->sum('downloads_count');

        $myRecentWorks = $user->works()
            ->with('category')
            ->latest()
            ->take(6)
            ->get();

        return view('user.dashboard', compact(
            'user',
            'myWorksCount',
            'myPublishedCount',
            'myDraftCount',
            'myTotalLikes',
            'myTotalViews',
            'myTotalDownloads',
            'myRecentWorks'
        ));
    }
}
