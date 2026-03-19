<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:255',
            'name' => 'nullable|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'instagram' => 'nullable|string|max:255',
            'github' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'showreel_video' => 'nullable|file|max:1048576',
            'cv_file' => 'nullable|mimes:pdf|max:10240',
        ]);

        $fields = ['site_name', 'name', 'tagline', 'bio', 'email', 'whatsapp', 'instagram', 'github', 'linkedin'];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                Setting::set($field, $request->input($field));
            }
        }

        // Profile photo upload
        if ($request->hasFile('profile_photo')) {
            $oldPhoto = Setting::get('profile_photo');
            if ($oldPhoto) {
                Storage::disk('public')->delete($oldPhoto);
            }
            $path = $request->file('profile_photo')->store('profile', 'public');
            Setting::set('profile_photo', $path);
        }

        // Showreel video upload
        if ($request->hasFile('showreel_video')) {
            $oldVideo = Setting::get('showreel_video');
            if ($oldVideo) {
                Storage::disk('public')->delete($oldVideo);
            }
            $path = $request->file('showreel_video')->store('showreel', 'public');
            Setting::set('showreel_video', $path);
        }

        // CV file upload
        if ($request->hasFile('cv_file')) {
            $oldCv = Setting::get('cv_file');
            if ($oldCv) {
                Storage::disk('public')->delete($oldCv);
            }
            $path = $request->file('cv_file')->store('cv', 'public');
            Setting::set('cv_file', $path);
        }

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan berhasil disimpan!');
    }
}
