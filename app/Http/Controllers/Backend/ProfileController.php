<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    //*SHOW 
    public function index()
    {
        return view('backend.profile.index');
    }

    //* UPDATE 
    public function update(Request $request)
    {
        $request->validate([
            'current_pass' => 'required',
            'new_pass' => 'required',
        ]);

        $user = Auth::user();

        $new_password = Hash::make($request->new_pass);

        if ($user && Hash::check($request->current_pass, $user->password)) {

            $user->update([
                'password' => $new_password,
            ]);

            return back()->with('success', 'password updated successfully!');
        }


        return "update data";
    }

    //* UPDATE PROFILE IMAGE
    public function updateProfileImage(Request $request)
    {
        // dd($request->all());


        // 1. Validate image
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $user = Auth::user();

        // 2. Check and delete old image
        if ($user->image && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }

        // 3. Upload new image (returns path like "profile/abc123.jpg")
        $imagePath = $request->file('image')->store('profile', 'public');

        // 4. Update database
        $user->update([
            'image' => $imagePath,
        ]);

        return back()->with('success', 'Image updated successfully!');
    }
}
