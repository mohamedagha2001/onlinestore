<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        return view('admin.site_settings.index', compact('settings'));
    }

    public function update(Request $request)
    {

        $settings = SiteSetting::firstOrNew();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            // 'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            // 'favicon' => 'nullable|image|mimes:ico,png|max:1024',
         ]);

        $data = $request->except(['_token', '_method', 'logo', 'favicon']);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($settings->logo) {
                Storage::delete($settings->logo);
            }
            $data['logo'] = $request->file('logo')->store('public/settings');
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            // Delete old favicon if exists
            if ($settings->favicon) {
                Storage::delete($settings->favicon);
            }
            $data['favicon'] = $request->file('favicon')->store('public/settings');
        }

        $settings->fill($data);
        $settings->save();

        return redirect()->back()->with('success', 'Settings updated successfully');
    }
}
