<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = \App\Models\Profile::first();
        return view('admin.profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = \App\Models\Profile::first();
        if (!$profile) {
            $profile = new \App\Models\Profile();
        }
        $profile->company_name = $request->input('company_name');
        $profile->description = $request->input('description');
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $logoPath = $logo->store('profile_logos', 'public');
            $profile->logo = $logoPath;
        }
        $profile->save();
        return redirect()->route('admin.profile.index')->with('success', 'Profil berhasil diperbarui.');
    }
}