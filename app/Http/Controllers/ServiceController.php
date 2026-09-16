<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    /**
     * Display a listing of services for Admin panel.
     */
    public function index()
    {
        $services = Service::orderBy('sort_order', 'asc')->latest()->get();
        return view('admin.services.service_view', compact('services'));
    }

    /**
     * Show form to create a new service.
     */
    public function create()
    {
        return view('admin.services.service_add');
    }

    /**
     * Store a newly created service in database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $uploadDir = public_path('uploads/services');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $imagePath = 'uploads/services/' . $filename;
        }

        Service::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'icon' => $request->icon ?? 'fa-gift',
            'short_description' => $request->short_description,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => $request->has('status') ? 1 : 0,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()->route('services.view')->with('success', 'Service created successfully!');
    }

    /**
     * Show form to edit an existing service.
     */
    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.service_edit', compact('service'));
    }

    /**
     * Update the specified service in database.
     */
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        $imagePath = $service->image;

        if ($request->hasFile('image')) {
            $uploadDir = public_path('uploads/services');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Delete old image if locally stored
            if (!empty($service->image) && !Str::startsWith($service->image, ['http://', 'https://'])) {
                $oldPath = public_path($service->image);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $imagePath = 'uploads/services/' . $filename;
        }

        $service->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'icon' => $request->icon ?? 'fa-gift',
            'short_description' => $request->short_description,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => $request->has('status') ? 1 : 0,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()->route('services.view')->with('success', 'Service updated successfully!');
    }

    /**
     * Delete the specified service.
     */
    public function delete($id)
    {
        $service = Service::findOrFail($id);

        if (!empty($service->image) && !Str::startsWith($service->image, ['http://', 'https://'])) {
            $oldPath = public_path($service->image);
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $service->delete();

        return redirect()->route('services.view')->with('success', 'Service deleted successfully!');
    }

    /**
     * Render the public storefront "Our Services" page.
     */
    public function frontendIndex()
    {
        $services = Service::where('status', 1)->orderBy('sort_order', 'asc')->latest()->get();
        return \Inertia\Inertia::render('Services/Index', compact('services'));
    }
}
