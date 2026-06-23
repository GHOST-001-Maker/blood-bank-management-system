<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodInventory;
use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BloodRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = BloodRequest::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('blood_type')) {
            $query->where('blood_type', $request->blood_type);
        }

        $requests = $query->latest()->paginate(15);
        return view('admin.requests.index', compact('requests'));
    }

    public function show(BloodRequest $bloodRequest)
    {
        $bloodRequest->load('user', 'approvedBy');
        $inventory = BloodInventory::where('blood_type', $bloodRequest->blood_type)->first();
        return view('admin.requests.show', compact('bloodRequest', 'inventory'));
    }

    public function approve(BloodRequest $bloodRequest)
    {
        $inventory = BloodInventory::where('blood_type', $bloodRequest->blood_type)->first();

        if (!$inventory || $inventory->units_available < $bloodRequest->units_needed) {
            return back()->with('error', 'Insufficient blood units in inventory.');
        }

        $bloodRequest->update([
            'status'      => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        $inventory->decrement('units_available', $bloodRequest->units_needed);
        $inventory->increment('units_reserved', $bloodRequest->units_needed);

        return back()->with('success', 'Blood request approved successfully.');
    }

    public function fulfill(BloodRequest $bloodRequest)
    {
        $inventory = BloodInventory::where('blood_type', $bloodRequest->blood_type)->first();

        $bloodRequest->update(['status' => 'fulfilled']);

        if ($inventory) {
            $inventory->decrement('units_reserved', $bloodRequest->units_needed);
        }

        return back()->with('success', 'Blood request marked as fulfilled.');
    }

    public function reject(BloodRequest $bloodRequest)
    {
        // If it was approved, restore inventory
        if ($bloodRequest->status === 'approved') {
            $inventory = BloodInventory::where('blood_type', $bloodRequest->blood_type)->first();
            if ($inventory) {
                $inventory->increment('units_available', $bloodRequest->units_needed);
                $inventory->decrement('units_reserved', $bloodRequest->units_needed);
            }
        }

        $bloodRequest->update(['status' => 'rejected']);
        return back()->with('success', 'Blood request rejected.');
    }
}
