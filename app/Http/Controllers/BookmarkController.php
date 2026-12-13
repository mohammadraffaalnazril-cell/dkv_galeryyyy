<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function toggle($workId)
    {
        $work = Work::findOrFail($workId);

        if ($work->status !== 'published') {
            abort(403, 'Hanya karya terbit yang dapat disimpan.');
        }

        $bookmark = Bookmark::where('user_id', Auth::id())->where('work_id', $workId)->first();

        if ($bookmark) {
            $bookmark->delete();
            $saved = false;
        } else {
            Bookmark::create(['user_id' => Auth::id(), 'work_id' => $workId]);
            $saved = true;
        }

        return response()->json(['saved' => $saved]);
    }

    public function index()
    {
        $bookmarks = Bookmark::where('user_id', Auth::id())
            ->with(['work.user', 'work.category'])
            ->latest()
            ->paginate(12);

        return view('works.bookmarks', compact('bookmarks'));
    }
}
