<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wisata;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreWisataRequest;
use App\Http\Requests\UpdateWisataRequest;


class WisataController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $wisatas = Wisata::latest()->paginate(6);

        return view('posts.wisata', ['wisatas'=> $wisatas ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.createwisata');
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
            'image'=>['nullable','image','mimes:jpeg, png, jpg','max:2048' ],
            'type' => ['required', 'string', 'max:255'],
        ]);
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $base64Image = base64_encode(file_get_contents($image));
            $fields['image'] = $base64Image;     
        }
        
        //Create
        Auth::user()->wisatas()->create($fields);
        
        //Redirect
        return back()->with('success', 'Your News was posted ');
        
   
    }

    /**
     * Display the specified resource.
     */
    public function show(Wisata $wisata)
    {
        return view('posts.showwisata', compact('wisata'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Wisata $wisata)
    {
        return view('posts.editwisata', compact('wisata'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Wisata $wisata)
    {
        $fields = $request->validate([
            'title' => ['required','max:255'],
            'body' => ['required'],
            'image'=>['nullable','image','mimes:jpeg, png, jpg','max:2048' ],
            'type' => ['required', 'string', 'max:255'],
        ]);

        $wisata->update($fields);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $base64Image = base64_encode(file_get_contents($image));
            $request->image = $base64Image;
            $request->save();
        }

        return redirect()->route('wisata')->with('success', 'Wisata/Budaya berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Wisata $wisata)
    {
        $wisata->delete();

        return redirect()->route('wisata')->with('success', 'Berita berhasil dihapus.');
    }

    public function wisataIndex()
    {
        $wisatas = Wisata::latest()->paginate(6);
        return view('admin.adminwisata', compact('wisatas'));
    }
}
