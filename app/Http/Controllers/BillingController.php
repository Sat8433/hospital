<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Patient;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index()
    {
        $records = Billing::with('patient')->where('hospital_id', auth()->user()->hospital_id)->latest()->paginate(10);
        return view('billings.index', compact('records'));
    }

    public function create()
    {
        $patients = Patient::where('hospital_id', auth()->user()->hospital_id)->get();
        return view('billings.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'total_amount' => 'required|numeric|min:0',
            'payment_mode' => 'required|string',
        ]);

        $total = $request->total_amount;
        $discount = $request->discount ?? 0;
        $gst = $request->gst ?? 0;
        $net = $total - $discount + $gst;

        Billing::create([
            'hospital_id' => auth()->user()->hospital_id,
            'patient_id' => $request->patient_id,
            'total_amount' => $total,
            'discount' => $discount,
            'gst' => $gst,
            'net_amount' => $net,
            'payment_mode' => $request->payment_mode,
            'status' => 'paid',
        ]);

        return redirect()->route('billings.index')->with('success', 'Bill generated successfully.');
    }
}
