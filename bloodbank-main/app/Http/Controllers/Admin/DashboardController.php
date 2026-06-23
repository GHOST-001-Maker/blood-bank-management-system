<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodInventory;
use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_donors'    => User::where('role', 'donor')->count(),
            'total_receivers' => User::where('role', 'receiver')->count(),
            'pending_requests' => BloodRequest::where('status', 'pending')->count(),
            'fulfilled_requests' => BloodRequest::where('status', 'fulfilled')->count(),
        ];

        $inventory       = BloodInventory::all();
        $recentRequests  = BloodRequest::with('user')->latest()->take(5)->get();
        $urgentRequests  = BloodRequest::with('user')
            ->whereIn('urgency', ['urgent', 'critical'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'inventory', 'recentRequests', 'urgentRequests'));
    }
}
