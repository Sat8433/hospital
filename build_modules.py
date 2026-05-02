import os

base_path = r"c:\xampp\htdocs\hospital-management"

controllers = {
    "PatientController": ("Patient", "patients", "name, mobile, abha_id"),
    "DoctorController": ("Doctor", "doctors", "name, specialization, availability"),
    "AppointmentController": ("Appointment", "appointments", "appointment_date, time_slot, status"),
    "BillingController": ("Billing", "billings", "total_amount, payment_mode, status"),
    "PharmacyController": ("Pharmacy", "pharmacies", "medicine_name, inventory_count, expiry_date"),
    "LabTestController": ("LabTest", "lab_tests", "test_name, status")
}

# 1. Update Controllers
for ctrl, (model, folder, fields) in controllers.items():
    content = f"""<?php
namespace App\\Http\\Controllers;

use App\\Models\\{model};
use Illuminate\\Http\\Request;

class {ctrl} extends Controller
{{
    public function index()
    {{
        // Data isolated to the hospital tenant
        $records = {model}::where('hospital_id', auth()->user()->hospital_id)->latest()->paginate(10);
        return view('{folder}.index', compact('records'));
    }}
}}
"""
    path = os.path.join(base_path, f"app/Http/Controllers/{ctrl}.php")
    with open(path, "w") as f:
        f.write(content)


# 2. Create Views
for ctrl, (model, folder, fields) in controllers.items():
    view_dir = os.path.join(base_path, f"resources/views/{folder}")
    os.makedirs(view_dir, exist_ok=True)
    
    view_content = f"""<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{{{ __('Manage {model}s') }}}}
            </h2>
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium shadow-sm transition-colors">
                + Add New {model}
            </button>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    
                    @if($records->isEmpty())
                        <div class="text-center py-16">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-1">No {model}s Found</h3>
                            <p class="text-gray-500">Get started by creating your first record.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        @foreach(explode(', ', '{fields}') as $field)
                                            <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{{{ ucwords(str_replace('_', ' ', $field)) }}}}</th>
                                        @endforeach
                                        <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($records as $record)
                                        <tr>
                                            @foreach(explode(', ', '{fields}') as $field)
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{{{ $record->$field }}}}</td>
                                            @endforeach
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <a href="#" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                                <a href="#" class="text-red-600 hover:text-red-900">Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{{{ $records->links() }}}}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
"""
    view_path = os.path.join(view_dir, "index.blade.php")
    with open(view_path, "w") as f:
        f.write(view_content)

print("Generated controllers and views.")
