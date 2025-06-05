<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use Illuminate\Auth\Events\Registered;


class ProfileController extends Controller
{
    public function index() {
        if (auth()->user()->isAdmin()) {
            return view('admin.adminprofile');
        }
        return view('users.profile');
    }

    public function edit()
    {
        return view('profile.edit', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
{
    $user = Auth::user();

    if ($request->hasFile('profile_picture') || $request->input('remove_profile_picture')) {
        $request->validate([
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $mimeType = $file->getMimeType();
            $base64Image = 'data:' . $mimeType . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));
            $user->profile_picture = $base64Image;
        } elseif ($request->input('remove_profile_picture')) {
            $user->profile_picture = null;
        }

        $user->save();
        return redirect()->route('profile.edit')->with('status', 'Foto profil berhasil diperbarui!');
    }

    $request->validate([
        'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
    ]);

    $user->username = $request->input('username');
    $user->save();

    return redirect()->route('profile.edit')->with('status', 'Profile berhasil diedit!');
}

    public function updateEmail(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password_for_email' => ['required', 'string', 'current_password'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->email = $request->input('email');
        $user->save();

        return redirect()->route('profile.edit')->with('status_email', 'Email updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', Password::defaults(), 'confirmed'],
        ]);

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return redirect()->route('profile.edit')->with('status_password', 'Password updated successfully!');
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password_for_delete' => ['required', 'string', 'current_password'],
        ]);

        Auth::logout();
        $user->delete(); // This will also delete the Base64 profile_picture data

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Your account has been deleted.');
    }
}