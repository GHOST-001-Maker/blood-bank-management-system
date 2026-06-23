<?php

namespace Database\Seeders;

use App\Models\BloodInventory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'       => 'Admin User',
            'email'      => 'admin@bloodbank.com',
            'password'   => Hash::make('password'),
            'role'       => 'admin',
            'blood_type' => 'O+',
            'phone'      => '0800000000',
            'is_active'  => true,
        ]);

        // Sample donor
        $donor = User::create([
            'name'       => 'John Donor',
            'email'      => 'donor@bloodbank.com',
            'password'   => Hash::make('password'),
            'role'       => 'donor',
            'blood_type' => 'A+',
            'phone'      => '0811111111',
            'is_active'  => true,
        ]);

        \App\Models\Donor::create([
            'user_id'    => $donor->id,
            'blood_type' => 'A+',
            'age'        => 28,
            'gender'     => 'male',
            'city'       => 'Lagos',
            'is_available' => true,
        ]);

        // Sample receiver
        User::create([
            'name'       => 'Jane Receiver',
            'email'      => 'receiver@bloodbank.com',
            'password'   => Hash::make('password'),
            'role'       => 'receiver',
            'blood_type' => 'B+',
            'phone'      => '0822222222',
            'is_active'  => true,
        ]);

        // Blood inventory for all types
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        foreach ($bloodTypes as $type) {
            BloodInventory::create([
                'blood_type'      => $type,
                'units_available' => rand(5, 50),
                'units_reserved'  => rand(0, 5),
            ]);
        }
    }
}
