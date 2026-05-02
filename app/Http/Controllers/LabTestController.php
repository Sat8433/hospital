<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use App\Models\Patient;
use Illuminate\Http\Request;

class LabTestController extends Controller
{
    public function index()
    {
        $records = LabTest::with('patient')->where('hospital_id', auth()->user()->hospital_id)->latest()->paginate(10);
        return view('lab_tests.index', compact('records'));
    }

    public function create()
    {
        $patients = Patient::where('hospital_id', auth()->user()->hospital_id)->get();
        return view('lab_tests.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'test_name' => 'required|string|max:255',
        ]);

        LabTest::create([
            'hospital_id' => auth()->user()->hospital_id,
            'patient_id' => $request->patient_id,
            'test_name' => $request->test_name,
            'status' => 'pending',
        ]);

        return redirect()->route('lab_tests.index')->with('success', 'Lab test request created.');
    }
}
