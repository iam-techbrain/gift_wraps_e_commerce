<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $topAnnouncement = SiteSetting::get('top_announcement', '✨ Complimentary gift wrap on orders above ₹999 | Free Delivery across India');
        return view('admin.settings.settings_view', compact('topAnnouncement'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'top_announcement' => 'required|string|max:255',
        ]);

        SiteSetting::set('top_announcement', $request->top_announcement);

        return redirect()->back()->with('success', 'Header Announcement updated successfully!');
    }
}
