<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BloodInventory;

class HomeControlller extends Controller
{
    public function index()
    {
        $inventory = BloodInventory::all();

        return view('welcome', compact('inventory'));
    }

  
    public function show($id)
    {
        return response()->json(['message' => "Show details for item with ID: $id"]);
    }   
    
}
