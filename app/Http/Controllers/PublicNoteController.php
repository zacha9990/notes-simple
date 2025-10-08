<?php

namespace App\Http\Controllers;

use App\Models\Note;

class PublicNoteController extends Controller
{
    public function show($uuid)
    {
        $note = Note::where('public_uuid', $uuid)
            ->where('is_public', true)
            ->firstOrFail();

        return view('public.show', compact('note'));
    }
}
