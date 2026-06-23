<?php

namespace App\Http\Controllers\Receiver;

use App\Http\Controllers\Controller;
use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloodRequestController extends Controller
{
    public function create()
    {
        return view('receiver.request');
    }

    public function store(Request $request)
    {
        $request->validate([
            'blood_type'   => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'units_needed' => 'required|integer|min:1|max:10',
            'urgency'      => 'required|in:normal,urgent,critical',
            'hospital'     => 'nullable|string|max:255',
            'city'         => 'nullable|string|max:100',
            'notes'        => 'nullable|string|max:1000',
        ]);

        BloodRequest::create([
            'user_id'      => Auth::id(),
            'blood_type'   => $request->blood_type,
            'units_needed' => $request->units_needed,
            'urgency'      => $request->urgency,
            'hospital'     => $request->hospital,
            'city'         => $request->city,
            'notes'        => $request->notes,
            'status'       => 'pending',
        ]);

        return redirect()->route('receiver.dashboard')
            ->with('success', 'Blood request submitted successfully. We will review it shortly.');
    }

    public function index()
    {
        $requests = BloodRequest::where('user_id', Auth::id())->latest()->paginate(10);
        return view('receiver.requests', compact('requests'));
    }

    public function destroy(BloodRequest $bloodRequest)
    {
        if ($bloodRequest->user_id !== Auth::id()) {
            abort(403);
        }

        if ($bloodRequest->status !== 'pending') {
            return back()->with('error', 'Only pending requests can be cancelled.');
        }

        $bloodRequest->delete();
        return back()->with('success', 'Request cancelled.');
    }
}
