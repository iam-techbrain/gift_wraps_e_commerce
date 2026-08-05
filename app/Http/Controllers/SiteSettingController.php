<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'top_announcement' => SiteSetting::get('top_announcement', '✨ Complimentary gift wrap on orders above ₹999 | Free Delivery across India'),
            'tax_rate' => SiteSetting::get('tax_rate', 5),
            'shipping_fee' => SiteSetting::get('shipping_fee', 50),
            'free_shipping_threshold' => SiteSetting::get('free_shipping_threshold', 500),
            'gift_wrap_fee' => SiteSetting::get('gift_wrap_fee', 40),
            'service_fee' => SiteSetting::get('service_fee', 60),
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
        ]);

        SiteSetting::set('top_announcement', $request->top_announcement);
        SiteSetting::set('tax_rate', $request->tax_rate);
        SiteSetting::set('shipping_fee', $request->shipping_fee);
        SiteSetting::set('free_shipping_threshold', $request->free_shipping_threshold);
        SiteSetting::set('gift_wrap_fee', $request->gift_wrap_fee);
        SiteSetting::set('service_fee', $request->service_fee);

        return redirect()->back()->with('success', 'Store Settings & Charges updated successfully!');
    }
}
