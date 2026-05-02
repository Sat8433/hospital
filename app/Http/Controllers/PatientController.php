<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $records = Patient::where('hospital_id', auth()->user()->hospital_id)->latest()->paginate(10);
        return view('patients.index', compact('records'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'gender' => 'required|string',
            'age' => 'nullable|integer',
        ]);

        Patient::create([
            'hospital_id' => auth()->user()->hospital_id,
            'name' => $request->name,
            'mobile' => $request->mobile,
            'gender' => $request->gender,
            'age' => $request->age,
            'address' => $request->address,
            'abha_id' => $request->abha_id,
        ]);

        return redirect()->route('patients.index')->with('success', 'Patient registered successfully.');
    }
}
