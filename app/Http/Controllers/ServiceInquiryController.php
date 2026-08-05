<?php

namespace App\Http\Controllers;

use App\Models\ServiceInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceInquiryController extends Controller
{
    /**
     * Store a new service inquiry from frontend.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_title' => 'required|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:50',
            'message' => 'nullable|string',
        ]);

        $inquiry = ServiceInquiry::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'service_id' => $validated['service_id'] ?? null,
            'service_title' => $validated['service_title'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? (Auth::check() ? Auth::user()->email : null),
            'phone' => $validated['phone'],
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your service inquiry has been submitted successfully.',
                'inquiry' => $inquiry
            ]);
        }

        return redirect()->back()->with('success', 'Your service inquiry has been submitted successfully! We will contact you soon.');
    }

    /**
     * Display listing of service inquiries in Admin Panel.
     */
    public function adminIndex(Request $request)
    {
        $query = ServiceInquiry::with(['user', 'service'])->latest();

        if ($request->has('status') && in_array($request->status, ['pending', 'replied', 'closed'])) {
            $query->where('status', $request->status);
        }

        $inquiries = $query->paginate(15);
        $pendingCount = ServiceInquiry::where('status', 'pending')->count();
        $repliedCount = ServiceInquiry::where('status', 'replied')->count();
        $totalCount = ServiceInquiry::count();

        return view('admin.services.inquiries', compact('inquiries', 'pendingCount', 'repliedCount', 'totalCount'));
    }

    /**
     * Admin Reply / Update Status for a Service Inquiry.
     */
    public function adminReply(Request $request, $id)
    {
        $inquiry = ServiceInquiry::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,replied,closed',
            'admin_response' => 'nullable|string',
        ]);

        $inquiry->update([
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response'],
            'replied_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Service Inquiry response updated successfully!');
    }

    /**
     * Admin Delete Service Inquiry.
     */
    public function adminDestroy($id)
    {
        $inquiry = ServiceInquiry::findOrFail($id);
        $inquiry->delete();

        return redirect()->back()->with('success', 'Service Inquiry deleted successfully.');
    }
}
