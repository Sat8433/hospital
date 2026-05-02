<?php

namespace App\Http\Controllers;

use App\Models\Pharmacy;
use Illuminate\Http\Request;

class PharmacyController extends Controller
{
    public function index()
    {
        $records = Pharmacy::where('hospital_id', auth()->user()->hospital_id)->latest()->paginate(10);
        return view('pharmacies.index', compact('records'));
    }

    public function create()
    {
        return view('pharmacies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'medicine_name' => 'required|string|max:255',
            'inventory_count' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        Pharmacy::create([
            'hospital_id' => auth()->user()->hospital_id,
            'medicine_name' => $request->medicine_name,
            'inventory_count' => $request->inventory_count,
            'expiry_date' => $request->expiry_date,
            'price' => $request->price,
        ]);

        return redirect()->route('pharmacies.index')->with('success', 'Medicine added to inventory.');
    }
}
