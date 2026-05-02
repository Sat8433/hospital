<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $records = Doctor::where('hospital_id', auth()->user()->hospital_id)->latest()->paginate(10);
        return view('doctors.index', compact('records'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
        ]);

        Doctor::create([
            'hospital_id' => auth()->user()->hospital_id,
            'name' => $request->name,
            'specialization' => $request->specialization,
            'availability' => $request->availability,
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor added successfully.');
    }
}
