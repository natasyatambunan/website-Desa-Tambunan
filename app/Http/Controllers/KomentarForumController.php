<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KomentarForum;
use App\Models\Forum;
use Illuminate\Support\Facades\Auth;

class KomentarForumController extends Controller
{
    public function store(Request $request, Forum $forum)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        KomentarForum::create([
            'user_id' => Auth::id(),
            'forum_id' => $forum->id,
            'body' => $request->body,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function update(Request $request, Forum $forum, KomentarForum $komentarForum)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);
    
        // Update the comment body
        $komentarForum->update([
            'body' => $request->body,
        ]);
    
        // Redirect back with success message
        return redirect()->route('showforum', $forum)->with('success', 'Komentar berhasil diperbarui.');
    }

    public function destroy(KomentarForum $komentarForum)
    {
        if (Auth::user()->isAdmin() || Auth::id() === $komentarForum->user_id) {
            $komentarForum->delete();
            return back()->with('success', 'Komentar berhasil dihapus.');
        }

        abort(403, 'Unauthorized action.');
    }
}
