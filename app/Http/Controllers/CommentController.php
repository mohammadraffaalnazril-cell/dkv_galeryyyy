<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Work;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, $workId)
    {
        $work = Work::findOrFail($workId);

        if ($work->status !== 'published' && Auth::id() !== $work->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Karya draft tidak dapat dikomentari.');
        }

        $request->validate([
            'body' => 'required|string|min:2|max:1000',
        ]);

        $work->comments()->create([
            'user_id' => Auth::id(),
            'body'    => $request->body,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function destroy($commentId)
    {
        $comment = Comment::with('work')->findOrFail($commentId);

        $isOwner     = Auth::id() === $comment->user_id;
        $isWorkOwner = Auth::id() === $comment->work->user_id;
        $isAdmin     = Auth::user()->role === 'admin';

        if (! $isOwner && ! $isWorkOwner && ! $isAdmin) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus komentar ini.');
        }

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
