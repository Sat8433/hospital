<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Super Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Manage Hospitals (Tenants)</h3>

                    @if(session('success'))
                        <div class="mb-4 text-green-600 font-medium">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="w-full border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">Hospital Name</th>
                                <th class="border p-2">Admin Name</th>
                                <th class="border p-2">Mobile</th>
                                <th class="border p-2">Status</th>
                                <th class="border p-2">Trial Ends</th>
                                <th class="border p-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr>
                                <td class="border p-2">{{ $user->name }}'s Hospital</td>
                                <td class="border p-2">{{ $user->name }}</td>
                                <td class="border p-2">{{ $user->mobile }}</td>
                                <td class="border p-2">
                                    <span class="px-2 py-1 rounded text-white text-sm 
                                        @if($user->subscription_status == 'active') bg-green-500 
                                        @elseif($user->subscription_status == 'trial') bg-yellow-500 
                                        @else bg-red-500 @endif">
                                        {{ ucfirst($user->subscription_status) }}
                                    </span>
                                </td>
                                <td class="border p-2">{{ $user->trial_end_date }}</td>
                                <td class="border p-2 space-y-2">
                                    <form method="POST" action="{{ route('super_admin.extend_trial', $user) }}" class="inline">
                                        @csrf
                                        <input type="date" name="trial_end_date" class="border p-1 text-sm rounded" required>
                                        <button class="bg-blue-500 text-white px-2 py-1 rounded text-sm">Extend</button>
                                    </form>

                                    <form method="POST" action="{{ route('super_admin.assign_plan', $user) }}" class="inline">
                                        @csrf
                                        <button class="bg-green-600 text-white px-2 py-1 rounded text-sm">Assign Plan</button>
                                    </form>

                                    <form method="POST" action="{{ route('super_admin.toggle_status', $user) }}" class="inline">
                                        @csrf
                                        <button class="bg-red-600 text-white px-2 py-1 rounded text-sm">Toggle Access</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Demo Requests Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-8">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Demo Requests (Leads)</h3>
                    
                    <table class="w-full border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border p-2">Hospital Name</th>
                                <th class="border p-2">Email</th>
                                <th class="border p-2">Request Date</th>
                                <th class="border p-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leads as $lead)
                            <tr>
                                <td class="border p-2">{{ $lead->hospital_name }}</td>
                                <td class="border p-2">{{ $lead->email }}</td>
                                <td class="border p-2">{{ $lead->created_at->format('M d, Y') }}</td>
                                <td class="border p-2">
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-bold uppercase">
                                        {{ $lead->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="border p-4 text-center text-gray-500">No demo requests yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
