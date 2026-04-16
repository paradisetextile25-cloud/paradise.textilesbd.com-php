<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class AdminServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceRequest::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $services = $query->paginate(20)->withQueryString();
        return view('admin.services.index', compact('services'));
    }

    public function show(int $id)
    {
        $service = ServiceRequest::with('user.profile')->findOrFail($id);
        return view('admin.services.show', compact('service'));
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status'     => ['required', 'in:open,in_progress,resolved,closed'],
            'admin_note' => ['nullable', 'string'],
        ]);

        ServiceRequest::findOrFail($id)->update([
            'status'     => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', 'Service request updated.');
    }
}
