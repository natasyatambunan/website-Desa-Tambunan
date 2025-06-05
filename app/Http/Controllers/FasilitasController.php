<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreFasilitasRequest;
use App\Http\Requests\UpdateFasilitasRequest;

class FasilitasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fasilitass = Fasilitas::latest()->paginate(6);

        return view('posts.fasilitas', ['fasilitass'=> $fasilitass ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.createfasilitas');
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
            'address'=> ['required', 'string', 'max:255'],
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $base64Image = base64_encode(file_get_contents($image));
            $fields['image'] = $base64Image;
        }

        //Create
        Auth::user()->fasilitas()->create($fields);

        //Redirect
        return back()->with('success', 'Your Facility was posted ');
    }

    /**
     * Display the specified resource.
     */
    public function show(Fasilitas $fasilitas)
    {
        return view('posts.showfasilitas', compact('fasilitas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fasilitas $fasilitas)
    {
        return view('posts.editfasilitas', compact('fasilitas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fasilitas $fasilitas)
    {
        $fields = $request->validate([
            'title' => ['required','max:255'],
            'body' => ['required'],
            'image'=>['nullable','image','mimes:jpeg, png, jpg','max:2048' ],
            'type' => ['required', 'string', 'max:255'],
            'address'=> ['required', 'string', 'max:255'],
        ]);

        $fasilitas->update($fields);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $base64Image = base64_encode(file_get_contents($image));
            $fasilitas->image = $base64Image;
            $fasilitas->save();
        }

        return redirect()->route('fasilitas')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fasilitas $fasilitas)
    {
        $fasilitas->delete();

        return redirect()->route('fasilitas')->with('success', 'Fasilitas berhasil dihapus.');
    }

    public function fasilitasIndex()
    {
        $fasilitass = Fasilitas::latest()->paginate(6);
        return view('admin.adminfasilitas', compact('fasilitass'));
    }
    
}
