<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user  = Auth::user();
        $donor = $user->donor;
        return view('donor.profile', compact('user', 'donor'));
    }

    public function update(Request $request)
    {
        $user  = Auth::user();
        $donor = $user->donor;

        $request->validate([
            'name'               => 'required|string|max:255',
            'phone'              => 'nullable|string|max:20',
            'address'            => 'nullable|string|max:255',
            'age'                => 'nullable|integer|min:18|max:65',
            'gender'             => 'nullable|in:male,female,other',
            'city'               => 'nullable|string|max:100',
            'medical_conditions' => 'nullable|string|max:500',
            'is_available'       => 'boolean',
        ]);

        $user->update([
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        if ($donor) {
            $donor->update([
                'age'                => $request->age,
                'gender'             => $request->gender,
                'city'               => $request->city,
                'medical_conditions' => $request->medical_conditions,
                'is_available'       => $request->boolean('is_available'),
            ]);
        }

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updateLastDonation(Request $request)
    {
        $donor = Auth::user()->donor;

        $request->validate([
            'last_donation_date' => 'required|date|before_or_equal:today',
        ]);

        $donor->update(['last_donation_date' => $request->last_donation_date]);
        return back()->with('success', 'Last donation date updated.');
    }
}
