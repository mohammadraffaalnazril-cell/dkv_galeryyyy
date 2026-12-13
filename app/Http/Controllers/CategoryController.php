<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Work;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['works' => fn($q) => $q->published()])->get();

        $popularWorks = Work::published()
            ->with(['user', 'category'])
            ->where('created_at', '>=', now()->subWeek())
            ->orderByDesc('views_count')
            ->take(3)
            ->get();

        if ($popularWorks->isEmpty()) {
            $popularWorks = Work::published()
                ->with(['user', 'category'])
                ->orderByDesc('views_count')
                ->take(3)
                ->get();
        }

        return view('categories.index', compact('categories', 'popularWorks'));
    }

    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $works = Work::published()
            ->where('category_id', $category->id)
            ->with('user')
            ->latest()
            ->paginate(12);

        return view('categories.show', compact('category', 'works'));
    }
}
