<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();
        return view('admin.banners.banner_view', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.banner_add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,jpg,png,webp|max:3072',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
        ]);

        $bannerPath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadDir = public_path('uploads/banners');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $bannerPath = 'uploads/banners/' . $filename;
        }

        Banner::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'image' => $bannerPath,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('banners.view')->with('success', 'Banner created successfully!');
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banners.banner_edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:3072',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
        ]);

        $bannerPath = $banner->image;

        if ($request->hasFile('image')) {
            $uploadDir = public_path('uploads/banners');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Remove old image
            if (!empty($banner->image)) {
                $oldPath = public_path($banner->image);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $bannerPath = 'uploads/banners/' . $filename;
        }

        $banner->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'button_text' => $request->button_text,
            'button_link' => $request->button_link,
            'image' => $bannerPath,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('banners.view')->with('success', 'Banner updated successfully!');
    }

    public function delete($id)
    {
        $banner = Banner::findOrFail($id);

        if (!empty($banner->image)) {
            $oldPath = public_path($banner->image);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $banner->delete();

        return redirect()->route('banners.view')->with('success', 'Banner deleted successfully!');
    }
}
