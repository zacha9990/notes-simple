<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::with('user', 'sharedWith')
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                ->orWhereHas('sharedWith', function ($q2) {
                    $q2->where('users.id', auth()->id());
                });
            })
            ->latest()
            ->get();

        return view('notes.index', compact('notes'));
    }


    public function create()
    {
        return view('notes.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Note::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        Auth::user()->notes()->create($validated);

        return redirect()->route('notes.index')->with('success', 'Catatan berhasil dibuat!');
    }

    public function edit(Note $note)
    {
        $this->authorize('update', $note);
        return view('notes.edit', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        $this->authorize('update', $note);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $note->update($validated);

        return redirect()->route('notes.index')->with('success', 'Catatan berhasil diperbarui!');
    }


    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);
        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Catatan dihapus.');
    }

    public function show(Note $note)
    {
        $this->authorize('view', $note);
        $note->load('user', 'sharedWith');
        return view('notes.show', compact('note'));
    }

    public function togglePublic(Note $note)
    {
        $this->authorize('update', $note);

        if ($note->is_public) {
            $note->update(['is_public' => false]);
            return back()->with('success', 'Catatan tidak lagi dibagikan ke publik.');
        }

        if (!$note->public_uuid) {
            $note->update(['public_uuid' => Str::uuid()]);
        }

        $note->update(['is_public' => true]);
        return back()->with('success', 'Catatan sekarang publik!');
    }
}
