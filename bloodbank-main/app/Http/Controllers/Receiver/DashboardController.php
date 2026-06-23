<?php

namespace App\Http\Controllers\Receiver;

use App\Http\Controllers\Controller;
use App\Models\BloodInventory;
use App\Models\BloodRequest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user      = Auth::user();
        $requests  = BloodRequest::where('user_id', $user->id)->latest()->get();
        $inventory = BloodInventory::all();

        return view('receiver.dashboard', compact('user', 'requests', 'inventory'));
    }
}
