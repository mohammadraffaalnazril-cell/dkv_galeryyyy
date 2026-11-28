<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle($workId)
    {
        $work = Work::findOrFail($workId);

        if ($work->status !== 'published' && Auth::id() !== $work->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Karya draft tidak dapat disukai.');
        }

        $like = Like::where('user_id', Auth::id())->where('work_id', $workId)->first();

        if ($like) {
            $like->delete();
            $work->decrement('likes_count');
            $liked = false;
        } else {
            Like::create(['user_id' => Auth::id(), 'work_id' => $workId]);
            $work->increment('likes_count');
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $work->fresh()->likes_count,
        ]);
    }
}
