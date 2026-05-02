<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        $records = Appointment::with(['patient', 'doctor'])->where('hospital_id', auth()->user()->hospital_id)->latest()->paginate(10);
        return view('appointments.index', compact('records'));
    }

    public function create()
    {
        $patients = Patient::where('hospital_id', auth()->user()->hospital_id)->get();
        $doctors = Doctor::where('hospital_id', auth()->user()->hospital_id)->get();
        return view('appointments.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date',
        ]);

        Appointment::create([
            'hospital_id' => auth()->user()->hospital_id,
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'time_slot' => $request->time_slot,
            'status' => 'scheduled',
        ]);

        return redirect()->route('appointments.index')->with('success', 'Appointment scheduled successfully.');
    }
}
