<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'top_announcement' => SiteSetting::get('top_announcement', '🎁 Thoughtful Gifts, Return Gifts & Toys | Free Delivery on Orders Above ₹500'),
            'tax_rate' => SiteSetting::get('tax_rate', 5),
            'shipping_fee' => SiteSetting::get('shipping_fee', 50),
            'free_shipping_threshold' => SiteSetting::get('free_shipping_threshold', 500),
            'gift_wrap_fee' => SiteSetting::get('gift_wrap_fee', 40),
            'service_fee' => SiteSetting::get('service_fee', 60),
            'site_logo' => SiteSetting::get('site_logo', null),
            'site_favicon' => SiteSetting::get('site_favicon', null),
        ];

        return view('admin.settings.settings_view', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'top_announcement' => 'required|string|max:255',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'shipping_fee' => 'required|numeric|min:0',
            'free_shipping_threshold' => 'required|numeric|min:0',
            'gift_wrap_fee' => 'required|numeric|min:0',
            'service_fee' => 'required|numeric|min:0',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'site_favicon' => 'nullable|file|mimes:ico,png,jpg,jpeg,webp,svg|max:2048',
        ]);

        SiteSetting::set('top_announcement', $request->top_announcement);
        SiteSetting::set('tax_rate', $request->tax_rate);
        SiteSetting::set('shipping_fee', $request->shipping_fee);
        SiteSetting::set('free_shipping_threshold', $request->free_shipping_threshold);
        SiteSetting::set('gift_wrap_fee', $request->gift_wrap_fee);
        SiteSetting::set('service_fee', $request->service_fee);

        $uploadPath = public_path('uploads/settings');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        if ($request->hasFile('site_logo')) {
            $logo = $request->file('site_logo');
            $logoName = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
            $logo->move($uploadPath, $logoName);

            $oldLogo = SiteSetting::get('site_logo');
            if ($oldLogo && file_exists(public_path($oldLogo))) {
                @unlink(public_path($oldLogo));
            }

            SiteSetting::set('site_logo', 'uploads/settings/' . $logoName);
        }

        if ($request->hasFile('site_favicon')) {
            $favicon = $request->file('site_favicon');
            $faviconName = 'favicon_' . time() . '.' . $favicon->getClientOriginalExtension();
            $favicon->move($uploadPath, $faviconName);

            $oldFavicon = SiteSetting::get('site_favicon');
            if ($oldFavicon && file_exists(public_path($oldFavicon))) {
                @unlink(public_path($oldFavicon));
            }

            SiteSetting::set('site_favicon', 'uploads/settings/' . $faviconName);
        }

        return redirect()->back()->with('success', 'Store Settings, Logo & Charges updated successfully!');
    }
}
