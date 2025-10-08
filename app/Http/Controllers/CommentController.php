<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Note;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Note $note)
    {
        $this->authorize('view', $note); // hanya bisa comment kalau bisa lihat note

        $validated = $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $note->comments()->create([
            'user_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Komentar ditambahkan!');
    }

    public function destroy(Note $note, Comment $comment)
    {
        if ($comment->user_id !== auth()->id() && $note->user_id !== auth()->id()) {
            abort(403, 'Kamu tidak punya izin hapus komentar ini.');
        }

        $comment->delete();

        return back()->with('success', 'Komentar dihapus.');
    }
}
