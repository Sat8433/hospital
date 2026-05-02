<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'hospital_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        Lead::create([
            'hospital_name' => $request->hospital_name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Your request has been sent! Our team will contact you soon.');
    }
}
