<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
        ]);

        ServiceRequest::create([
            'user_id'     => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => ServiceRequest::STATUS_OPEN,
        ]);

        return redirect()->route('account.orders')
            ->with('success', 'Your service request has been submitted. We will get back to you soon.');
    }
}
