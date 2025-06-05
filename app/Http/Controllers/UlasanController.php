<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;
use App\Http\Requests\StoreFasilitasRequest;
use App\Http\Requests\UpdateFasilitasRequest;
use Illuminate\Support\Facades\Auth;



class UlasanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'reviewable_type'=>['required', 'string'],
            'reviewable_id'=>['required', 'integer'],
            'rating'=>['required', 'integer', 'min:1', 'max:5'],
            'review'=>['nullable', 'string'],
        ]);

        $modelClass = $request->reviewable_type;

        if(!class_exists($modelClass)) abort(404);

        $reviewable = $modelClass::findOrfail($request->reviewable_id);

        $existingReview = $reviewable->ulasan()
        ->where('user_id', auth()->id())
        ->first();

        if($existingReview) {
            return back()->with('error', 'Kamu sudah memiliki ulasan');
        }

        $review = $reviewable->ulasan()->create([
            'user_id'=>auth()->id(),
            'rating'=>$request->rating,
            'review'=>$request->review,
        ]);

        return back()->with('success', 'Review berhasil dikirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ulasan $ulasan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ulasan $ulasan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ulasan $ulasan)
    {
        if($ulasan->user_id !== auth()->id()) {
            return back()->with('error, Kamu tidak memiliki izin');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string',
        ]);

        $ulasan->update([
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return back()->with('success', 'Ulasan diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ulasan $ulasan)
    {
        if (auth()->id() === $ulasan->user_id || auth()->user()->isAdmin()) {
            $ulasan->delete();
    
            return back()->with('success', 'Ulasan berhasil dihapus.');
        }
    
        return back()->with('error', 'Anda tidak memiliki izin untuk menghapus ulasan ini.');
    }
    
}
