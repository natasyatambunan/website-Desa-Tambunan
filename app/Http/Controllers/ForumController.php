<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Forum;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreForumRequest;
use App\Http\Requests\UpdateForumRequest;

class ForumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $forums = Forum::latest()->paginate(6);

        return view('posts.forum', ['forums'=> $forums ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.createforum');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validasi

        $fields = $request->validate([
            'title'=>['required', 'max:255'],
            'body'=>['required'],
        ]);
                
        //Create
        Auth::user()->forums()->create($fields);
                
        //Redirect
        return back()->with('success', 'Your News was posted ');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Forum $forum)
    {
        return view('posts.showforum', compact('forum'));

        $forum->load('komentarForums.user'); // eager load komentar with user info

    return view('posts.showforum', compact('forum'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Forum $forum)
    {
        return view('posts.editforum', compact('forum'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Forum $forum)
    {
        $fields = $request->validate([
            'title' => ['required','max:255'],
            'body' => ['required'],
        ]);

        $forum->update($fields);

        return redirect()->route('forum')->with('success', 'Wisata/Budaya berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Forum $forum)
    {
        $forum->delete();

        return redirect()->route('forum')->with('success', 'Berita berhasil dihapus.');
    }

    public function forumIndex()
    {
        $forums = Forum::latest()->paginate(6);
        return view('admin.adminforum', compact('forums'));
    }
}
