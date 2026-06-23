<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\BloodInventory;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user      = Auth::user();
        $donor     = $user->donor;
        $inventory = BloodInventory::all();

        return view('donor.dashboard', compact('user', 'donor', 'inventory'));
    }
}
