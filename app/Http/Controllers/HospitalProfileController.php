<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Doctor;
use Illuminate\Http\Request;

class HospitalProfileController extends Controller
{
    public function show($id)
    {
        $hospital = Hospital::findOrFail($id);
        $doctors = Doctor::where('hospital_id', $id)->get();
        
        return view('public_hospital_profile', compact('hospital', 'doctors'));
    }
}
