<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreUserProfileRequest;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        return view('user.dashboard',get_defined_vars());
    }

    public function UserProfileShow()
    {
        $user = Auth::user();

        return view('user.profile.show', get_defined_vars());
    }

    // Display the edit form
    public function UserProfileEdit()
    {
        $user = Auth::user();
        return view('user.profile.edit', get_defined_vars());
    }

    // Update the profile
    public function UserProfileUpdate(StoreUserProfileRequest $request)
    {
        $user = Auth::user();
        $data = $request->validated();

        if ($request->hasFile('image')) {
            Storage::delete("public/profile_images/users/$user->id/$user->image");
            $image = $request->image;
            $imageName = time() . '.' . $image->getClientOriginalName();
            $image->storeAs('public/profile_images/users/' . $user->id.'/', $imageName, 'public');
            $data['image'] = $imageName;
        }

        $user->update($data);
        return redirect()->route('user.profile.show')->with('success', 'Profile updated successfully!');
    }






    
}

