<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\User;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        $users = User::where('role', 'hospital_admin')->get();
        $leads = Lead::latest()->get();
        return view('super_admin.dashboard', compact('users', 'leads'));
    }

    public function extendTrial(Request $request, User $user)
    {
        $request->validate([
            'trial_end_date' => 'required|date'
        ]);

        $user->update([
            'trial_end_date' => $request->trial_end_date,
            'subscription_status' => 'trial'
        ]);

        return back()->with('success', 'Trial extended successfully.');
    }

    public function assignSubscription(Request $request, User $user)
    {
        $user->update([
            'subscription_status' => 'active',
            'trial_end_date' => null
        ]);

        return back()->with('success', 'Subscription assigned successfully.');
    }

    public function toggleStatus(User $user)
    {
        if ($user->subscription_status == 'expired') {
            $user->update(['subscription_status' => 'active']);
        } else {
            $user->update(['subscription_status' => 'expired']);
        }

        return back()->with('success', 'Status toggled successfully.');
    }
}
