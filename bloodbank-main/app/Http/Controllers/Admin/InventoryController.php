<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodInventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventory = BloodInventory::all();
        return view('admin.inventory.index', compact('inventory'));
    }

    public function update(Request $request, BloodInventory $inventory)
    {
        $request->validate([
            'units_available' => 'required|integer|min:0',
        ]);

        $inventory->update(['units_available' => $request->units_available]);
        return back()->with('success', "Inventory for {$inventory->blood_type} updated.");
    }

    public function addUnits(Request $request, BloodInventory $inventory)
    {
        $request->validate([
            'units' => 'required|integer|min:1',
        ]);

        $inventory->increment('units_available', $request->units);
        return back()->with('success', "{$request->units} units of {$inventory->blood_type} added.");
    }
}
