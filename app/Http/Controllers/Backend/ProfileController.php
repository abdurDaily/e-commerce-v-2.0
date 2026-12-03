<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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

        if($user && Hash::check($request->current_pass, $user->password)){

            $user->update([
                'password' => $new_password,
            ]);

            return back()->with('success', 'password updated successfully!');
        }


        return "update data";
    }

    //* UPDATE IMAGE
    public function updateImage(Request $request){
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp',
        ],[
            'image.required' => 'Please select an image to upload.',
            'image.image' => 'The selected file must be an image.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, webp.',
        ]);

        $user = Auth::user();

        if($user){
            // Handle image update logic here
            if($request->hasFile('image')){
                $image = $request->hasFile('image');
                $imageName = time() . '.' . $request->image->extension();
                $request->image->move(public_path('images/profile'), $imageName);
                $user->update([
                    'image' => $imageName,
                ]);
                return back()->with('success', 'password updated successfully!');
            }
        }
    }
}
