<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreSellerProfileRequest;

class SellerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        return view('seller.dashboard',get_defined_vars());
    }

    public function SellerProfileShow()
    {
        $user = Auth::user();

        return view('seller.profile.show', get_defined_vars());
    }

    // Display the edit form
    public function SellerProfileEdit()
    {
        $user = Auth::user();
        return view('seller.profile.edit', get_defined_vars());
    }

    // Update the profile
    public function SellerProfileUpdate(StoreSellerProfileRequest $request)
    {
        $user = Auth::user();
        $data = $request->validated();

        if ($request->hasFile('image')) {
            Storage::delete("public/profile_images/seller/$user->id/$user->image");
            $image = $request->image;
            $imageName = time() . '.' . $image->getClientOriginalName();
            $image->storeAs('public/profile_images/seller/' . $user->id, $imageName, 'public');
            $data['image'] = $imageName;
        }

        $user->update($data);
        return redirect()->route('seller.profile.show')->with('success', 'Profile updated successfully!');
    }
}
