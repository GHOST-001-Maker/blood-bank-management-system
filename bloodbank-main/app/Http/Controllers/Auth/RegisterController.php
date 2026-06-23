<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:6|confirmed',
            'role'       => 'required|in:donor,receiver',
            'phone'      => 'nullable|string|max:20',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address'    => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
            'phone'      => $request->phone,
            'blood_type' => $request->blood_type,
            'address'    => $request->address,
        ]);

        // If donor, create donor profile
        if ($user->isDonor()) {
            Donor::create([
                'user_id'    => $user->id,
                'blood_type' => $request->blood_type,
                'age'        => $request->age,
                'gender'     => $request->gender,
                'city'       => $request->city,
            ]);
        }

        Auth::login($user);

        return redirect()->route($user->role . '.dashboard')
            ->with('success', 'Registration successful! Welcome to Blood Bank.');
    }
}
