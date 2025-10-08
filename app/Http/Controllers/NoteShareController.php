<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NoteShareController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function shareToUser(Request $request, Note $note)
    {
        $this->authorize('share', $note);

        $data = $request->validate([
            'email' => ['required','email','exists:users,email'],
            'permission' => ['required', Rule::in(['view','edit'])],
        ]);

        $target = User::where('email', $data['email'])->first();

        if ($target->id === $note->user_id) {
            return back()->with('error', 'Tidak bisa membagikan ke pemilik note.');
        }

        $note->shareWith($target, $data['permission'], auth()->id());

        // optional: notify user (see note below)
        // $target->notify(new \App\Notifications\NoteSharedNotification($note, auth()->user(), $data['permission']));

        return back()->with('success', "Catatan dibagikan ke {$target->email} ({$data['permission']}).");
    }

    public function revokeShare(Note $note, User $user)
    {
        $this->authorize('share', $note);

        $note->revokeShare($user);

        return back()->with('success', "Akses untuk {$user->email} telah dicabut.");
    }
}
