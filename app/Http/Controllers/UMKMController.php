<?php

namespace App\Http\Controllers;

use App\Models\UMKM;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreUMKMRequest;
use App\Http\Requests\UpdateUMKMRequest;

class UMKMController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $umkms = Umkm::latest()->paginate(6);

        return view('posts.umkm', ['umkms'=> $umkms ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.createumkm');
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
        Auth::user()->umkms()->create($fields);
        
        //Redirect
        return back()->with('success', 'Your Facility was posted ');        
    }

    /**
     * Display the specified resource.
     */
    public function show(Umkm $umkm)
    {
        return view('posts.showumkm', compact('umkm'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Umkm $umkm)
    {
        return view('posts.editumkm', compact('umkm'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Umkm $umkm)
    {
        $fields = $request->validate([
            'title' => ['required','max:255'],
            'body' => ['required'],
            'image'=>['nullable','image','mimes:jpeg, png, jpg','max:2048' ],
            'type' => ['required', 'string', 'max:255'],
            'address'=> ['required', 'string', 'max:255'],
        ]);

        $umkm->update($fields);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $base64Image = base64_encode(file_get_contents($image));
            $umkm->image = $base64Image;
            $umkm->save();
        }

        return redirect()->route('umkm')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Umkm $umkm)
    {
        $umkm->delete();

        return redirect()->route('umkm')->with('success', 'Fasilitas berhasil dihapus.');
    }

    public function umkmIndex()
    {
        $umkms = Umkm::latest()->paginate(6);
        return view('admin.adminumkm', compact('umkms'));
    }
}
