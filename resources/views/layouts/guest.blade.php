<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MedSaaS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <link rel="stylesheet" href="{{ asset('build/assets/app-Dem_dfcx.css') }}">
        <script src="{{ asset('build/assets/app-BXDIKfr3.js') }}" defer></script>
        <style>
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-white">
        <div class="min-h-screen flex flex-col md:flex-row">
            
            <!-- Left Side Form -->
            <div class="flex-1 flex flex-col justify-center px-4 sm:px-6 lg:flex-none lg:px-20 xl:px-24">
                <div class="mx-auto w-full max-w-sm lg:w-96">
                    <div class="mb-10">
                        <a href="/" class="flex items-center gap-2">
                            <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            </div>
                            <span class="font-bold text-2xl tracking-tight text-gray-900">Med<span class="text-indigo-600">SaaS</span></span>
                        </a>
                        <h2 class="mt-8 text-2xl font-bold leading-9 tracking-tight text-gray-900">Welcome to MedSaaS</h2>
                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            The complete hospital management platform.
                        </p>
                    </div>

                    <div class="mt-10">
                        {{ $slot }}
                    </div>
                </div>
            </div>

            <!-- Right Side Image/Gradient -->
            <div class="hidden lg:flex lg:flex-1 relative bg-indigo-900 w-full items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center opacity-20 mix-blend-overlay"></div>
                <div class="absolute inset-0 bg-gradient-to-tr from-indigo-900 to-cyan-800 opacity-90"></div>
                <div class="relative z-10 max-w-lg px-8 text-center">
                    <h2 class="text-3xl font-bold text-white mb-6">Manage Your Clinic with Ease</h2>
                    <ul class="text-indigo-100 text-lg space-y-4 text-left mx-auto inline-block">
                        <li class="flex items-center gap-3"><svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Fast OPD & Patient Management</li>
                        <li class="flex items-center gap-3"><svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Simple Digital Billing (UPI/Cards)</li>
                        <li class="flex items-center gap-3"><svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Pharmacy Stock & Expiry Alerts</li>
                        <li class="flex items-center gap-3"><svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> ABDM Ready (NHA Guidelines)</li>
                    </ul>
                </div>
            </div>
        </div>
    </body>
</html>
