<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class AdminProfileController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::first();
        return view('admin.profile.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'about' => 'required|string',
            'vision_mission' => 'nullable|string',
            'address' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:30',
        ]);

        $profile = CompanyProfile::first();
        if ($profile) {
            $profile->update($data);
        } else {
            CompanyProfile::create($data);
        }

        return back()->with('success', 'Profil Perusahaan berhasil disimpan!');
    }
}