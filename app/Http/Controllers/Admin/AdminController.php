<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $registrations = Registration::latest()->paginate(10);
        return view('admin.dashboard', compact('registrations'));
    }

    public function editContent()
    {
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        return view('admin.content', compact('settings'));
    }

    public function updateContent(Request $request)
    {
        $data = $request->except('_token');
        
        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Konten website berhasil diperbarui!');
    }
}
