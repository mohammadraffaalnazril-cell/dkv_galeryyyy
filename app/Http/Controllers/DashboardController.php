<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $categories = Category::select('id', 'nama_category')->get();

        $latestWorks = Work::published()
            ->with(['user', 'category'])
            ->orderByDesc('is_featured')
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', compact(
            'user', 'categories', 'latestWorks'
        ));
    }

    public function userDashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $myStats = Work::where('user_id', $user->id)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'published' THEN 1 ELSE 0 END) as published")
            ->selectRaw("SUM(CASE WHEN status = 'draft' THEN 1 ELSE 0 END) as draft")
            ->selectRaw('COALESCE(SUM(likes_count), 0) as likes')
            ->selectRaw('COALESCE(SUM(views_count), 0) as views')
            ->selectRaw('COALESCE(SUM(downloads_count), 0) as downloads')
            ->first();

        $myWorksCount = (int) $myStats->total;
        $myPublishedCount = (int) $myStats->published;
        $myDraftCount = (int) $myStats->draft;
        $myTotalLikes = (int) $myStats->likes;
        $myTotalViews = (int) $myStats->views;
        $myTotalDownloads = (int) $myStats->downloads;

        $myRecentWorks = Work::where('user_id', $user->id)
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
