<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdminProfileRequest;
use App\Models\User;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        return view('admin.dashboard', get_defined_vars());
    }
    // Display the profile page
    public function AdminProfileShow()
    {
        $user = Auth::user();
        
        return view('admin.profile.show', get_defined_vars());
    }

    // Display the edit form
    public function AdminProfileEdit()
    {
        $user = Auth::user();
        return view('admin.profile.edit', get_defined_vars());
    }

    // Update the profile
    public function AdminProfileUpdate(StoreAdminProfileRequest $request)
    {
        $user = Auth::user();
        $data = $request->validated();

        if ($request->hasFile('image')) {
            Storage::delete("public/profile_images/$user->image");
            $image = $request->image;
            $imageName = time() . '.' . $image->getClientOriginalName();
            $image->storeAs('public/profile_images/admin/', $imageName,'public');
            $data['image'] = $imageName;
        }
        
        $user->update($data);
        return redirect()->route('admin.profile.show')->with('success', 'Profile updated successfully!');
    }
}
