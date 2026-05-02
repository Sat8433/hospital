<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                {{ __('Clinic Dashboard') }}
            </h2>
            @if(auth()->user()->subscription_status === 'trial')
                <div class="flex items-center gap-4">
                    <a href="{{ route('hospital.public_profile', auth()->user()->hospital_id) }}" target="_blank" class="bg-white text-indigo-600 px-4 py-2 rounded-full text-sm font-bold border border-indigo-200 shadow-sm hover:bg-indigo-50 transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        View Public Website
                    </a>
                    <div class="bg-indigo-100 text-indigo-800 px-4 py-2 rounded-full text-sm font-semibold border border-indigo-200 shadow-sm">
                        Trial Active (Ends: {{ \Carbon\Carbon::parse(auth()->user()->trial_end_date)->format('M d, Y') }})
                    </div>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(auth()->user()->subscription_status === 'expired')
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm mb-8 flex items-center gap-3" role="alert">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <div>
                        <strong class="font-bold">Subscription Expired!</strong>
                        <span class="block sm:inline">Your system is currently in read-only mode. Please upgrade your plan to restore full access.</span>
                    </div>
                </div>
            @endif

            <!-- Analytics / ROI Section -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Patients</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ \App\Models\Patient::where('hospital_id', auth()->user()->hospital_id)->count() }}</p>
                    <p class="text-xs text-green-600 mt-2 font-medium">↑ 12% from last month</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500 uppercase">Total Revenue</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">₹{{ number_format(\App\Models\Billing::where('hospital_id', auth()->user()->hospital_id)->sum('net_amount'), 2) }}</p>
                    <p class="text-xs text-green-600 mt-2 font-medium">↑ 8.4% from last month</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500 uppercase">Active Doctors</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ \App\Models\Doctor::where('hospital_id', auth()->user()->hospital_id)->count() }}</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 bg-indigo-50 border-indigo-100">
                    <p class="text-sm font-medium text-indigo-600 uppercase">Refer & Earn</p>
                    <p class="text-xs text-indigo-500 mt-1">Refer a clinic and get 1 month extension!</p>
                    <div class="mt-4 flex items-center gap-2">
                        <code class="bg-white px-2 py-1 rounded text-indigo-700 font-bold border border-indigo-200">MED-{{ auth()->user()->id }}-{{ substr(auth()->user()->name, 0, 3) }}</code>
                        <button class="text-indigo-600 hover:text-indigo-800 text-xs font-bold">Copy</button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Patients Card -->
                <a href="{{ route('patients.index') }}" class="group bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all border border-gray-100 flex flex-col items-start relative overflow-hidden">
                    <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Patients & OPD</h3>
                    <p class="text-gray-500 mt-2 text-sm">Register patients, manage history, and handle OPD walk-ins.</p>
                </a>

                <!-- Doctors Card -->
                <a href="{{ route('doctors.index') }}" class="group bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all border border-gray-100 flex flex-col items-start relative overflow-hidden">
                    <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Doctors</h3>
                    <p class="text-gray-500 mt-2 text-sm">Manage doctor schedules, availability, and specialty mapping.</p>
                </a>

                <!-- Appointments Card -->
                <a href="{{ route('appointments.index') }}" class="group bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all border border-gray-100 flex flex-col items-start relative overflow-hidden">
                    <div class="w-12 h-12 bg-cyan-50 text-cyan-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Appointments</h3>
                    <p class="text-gray-500 mt-2 text-sm">Book online appointments, manage queues and tokens.</p>
                </a>

                <!-- Billing Card -->
                <a href="{{ route('billings.index') }}" class="group bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all border border-gray-100 flex flex-col items-start relative overflow-hidden">
                    <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Billing</h3>
                    <p class="text-gray-500 mt-2 text-sm">Create digital invoices, process UPI/Card payments, manage GST.</p>
                </a>

                <!-- Pharmacy Card -->
                <a href="{{ route('pharmacies.index') }}" class="group bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all border border-gray-100 flex flex-col items-start relative overflow-hidden">
                    <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Pharmacy</h3>
                    <p class="text-gray-500 mt-2 text-sm">Monitor medicine stock levels, set expiry alerts, handle sales.</p>
                </a>

                <!-- Lab Card -->
                <a href="{{ route('lab_tests.index') }}" class="group bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all border border-gray-100 flex flex-col items-start relative overflow-hidden">
                    <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">Lab Records</h3>
                    <p class="text-gray-500 mt-2 text-sm">Upload test reports securely directly into patient profiles.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
