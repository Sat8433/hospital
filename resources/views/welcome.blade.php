<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MedSaaS - Complete Hospital Management</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('build/assets/app-Dem_dfcx.css') }}">
    <script src="{{ asset('build/assets/app-BXDIKfr3.js') }}" defer></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-nav {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .gradient-text {
            background: linear-gradient(135deg, #4F46E5 0%, #06B6D4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-bg {
            background-color: #f8fafc;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 32px 32px;
        }
    </style>
</head>
<body class="antialiased text-gray-900 bg-white">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <span class="font-bold text-2xl tracking-tight text-gray-900">Med<span class="text-indigo-600">SaaS</span></span>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">Features</a>
                    <a href="#pricing" class="text-gray-600 hover:text-indigo-600 font-medium transition-colors">Pricing</a>
                    
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-medium text-gray-900 hover:text-indigo-600 transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="font-medium text-gray-900 hover:text-indigo-600 transition-colors">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-full font-medium transition-all shadow-md hover:shadow-xl hover:-translate-y-0.5">Register Hospital</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden hero-bg">
        <div class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80" aria-hidden="true">
            <div class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-30 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-sm font-semibold mb-8 animate-bounce">
                <span class="flex h-2 w-2 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                Now ABDM Ready for Indian Clinics
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-gray-900 mb-8 leading-tight">
                Modernize Your Clinic with <br class="hidden md:block" />
                <span class="gradient-text">Intelligent Software</span>
            </h1>
            
            <p class="mt-6 text-xl text-gray-600 max-w-3xl mx-auto mb-10 leading-relaxed">
                A complete, multi-tenant SaaS platform built for hospitals. Manage OPD, Billing, Pharmacy, and Appointments effortlessly. Get started in minutes.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-full font-bold text-lg transition-all shadow-lg shadow-indigo-200 hover:shadow-xl hover:-translate-y-1">
                    Start 2-Month Free Trial
                </a>
                <a href="#features" class="bg-white hover:bg-gray-50 text-gray-900 border border-gray-200 px-8 py-4 rounded-full font-bold text-lg transition-all shadow-sm hover:shadow-md">
                    Explore Features
                </a>
            </div>
            
            <!-- Dashboard Mockup Image -->
            <div class="mt-20 relative mx-auto max-w-5xl">
                <div class="rounded-xl bg-gray-900/5 p-2 ring-1 ring-inset ring-gray-900/10 lg:-m-4 lg:rounded-2xl lg:p-4 shadow-2xl transition hover:scale-[1.02] duration-500">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=2070&auto=format&fit=crop" alt="App dashboard" width="2432" height="1442" class="rounded-md shadow-2xl ring-1 ring-gray-900/10" style="filter: hue-rotate(220deg);">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-indigo-600 font-semibold tracking-wide uppercase text-sm">Features</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Everything you need to run your hospital
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="p-8 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-transparent hover:border-gray-100 group">
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">OPD Management</h3>
                    <p class="text-gray-600">Fast patient entry, mobile number search, and a robust token-based queue system for seamless walk-ins.</p>
                </div>

                <!-- Feature 2 -->
                <div class="p-8 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-transparent hover:border-gray-100 group">
                    <div class="w-12 h-12 bg-cyan-100 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Digital Billing</h3>
                    <p class="text-gray-600">Instant invoice generation, multi-mode payments (UPI, Card, Cash), discount handling, and optional GST.</p>
                </div>

                <!-- Feature 3 -->
                <div class="p-8 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-transparent hover:border-gray-100 group">
                    <div class="w-12 h-12 bg-rose-100 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pharmacy Inventory</h3>
                    <p class="text-gray-600">Track medicine stock, receive expiry alerts, and integrate prescriptions directly into the pharmacy module.</p>
                </div>

                <!-- Feature 4 -->
                <div class="p-8 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-transparent hover:border-gray-100 group">
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Doctor Scheduling</h3>
                    <p class="text-gray-600">Manage doctor availability, book appointments, and maintain detailed consultation notes securely.</p>
                </div>

                <!-- Feature 5 -->
                <div class="p-8 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-transparent hover:border-gray-100 group">
                    <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Lab Records</h3>
                    <p class="text-gray-600">Maintain test records and upload PDF reports securely against patient profiles for easy doctor access.</p>
                </div>

                <!-- Feature 6 -->
                <div class="p-8 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-transparent hover:border-gray-100 group">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">ABDM Readiness</h3>
                    <p class="text-gray-600">Future-proof architecture with ABHA ID integration, consent flags, and FHIR format preparation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="py-24 bg-slate-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-extrabold text-gray-900 mb-4">Simple, transparent pricing</h2>
                <p class="text-gray-600 text-lg">No hidden fees. Try it free, then upgrade.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                <!-- Free Trial -->
                <div class="bg-white rounded-3xl p-10 shadow-xl border border-gray-100 hover:scale-105 transition-transform duration-300 flex flex-col">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-900">Free Trial</h3>
                        <span class="bg-indigo-100 text-indigo-700 px-4 py-1 rounded-full text-sm font-bold">Recommended</span>
                    </div>
                    <div class="mb-6">
                        <span class="text-5xl font-extrabold text-gray-900">₹0</span>
                        <span class="text-gray-500 font-medium">for 2 months</span>
                    </div>
                    <p class="text-gray-600 mb-8 leading-relaxed">Perfect to test the platform in your clinic and see the results firsthand.</p>
                    
                    <ul class="space-y-4 mb-10 flex-1">
                        <li class="flex items-center gap-3 text-gray-700 font-medium">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Full Access to All Modules
                        </li>
                        <li class="flex items-center gap-3 text-gray-700 font-medium">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Unlimited Patients
                        </li>
                        <li class="flex items-center gap-3 text-gray-700 font-medium">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Unlimited Staff Accounts
                        </li>
                        <li class="flex items-center gap-3 text-gray-700 font-medium">
                            <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Your own website for your hospital
                        </li>
                    </ul>
                    
                    <a href="{{ route('register') }}" class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-2xl shadow-lg transition-colors">
                        Start Free Trial
                    </a>
                </div>

                <!-- Annual Plan -->
                <div class="bg-indigo-900 rounded-3xl p-10 shadow-2xl relative overflow-hidden text-white hover:scale-105 transition-transform duration-300 flex flex-col">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-bl-full"></div>
                    <div class="flex justify-between items-center mb-6 relative z-10">
                        <h3 class="text-2xl font-bold">Annual Plan</h3>
                        <span class="bg-cyan-400 text-indigo-900 px-4 py-1 rounded-full text-sm font-bold italic">Best Value</span>
                    </div>
                    <div class="mb-6 relative z-10">
                        <span class="text-5xl font-extrabold">₹999</span>
                        <span class="text-indigo-200 font-medium">/year</span>
                    </div>
                    <p class="text-indigo-100 mb-8 leading-relaxed relative z-10">Incredible value for a complete hospital management system.</p>
                    
                    <ul class="space-y-4 mb-10 relative z-10 flex-1">
                        <li class="flex items-center gap-3 text-indigo-100 font-medium">
                            <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Everything in Free Trial
                        </li>
                        <li class="flex items-center gap-3 text-indigo-100 font-medium">
                            <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Priority Support
                        </li>
                        <li class="flex items-center gap-3 text-indigo-100 font-medium">
                            <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Data Export & Analytics
                        </li>
                        <li class="flex items-center gap-3 text-indigo-100 font-medium">
                            <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Your own website for your hospital
                        </li>
                    </ul>
                    
                    <a href="{{ route('register') }}" class="block text-center bg-cyan-400 hover:bg-cyan-300 text-indigo-900 font-bold py-4 rounded-2xl shadow-lg transition-colors relative z-10">
                        Upgrade Anytime
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Lead Capture Section -->
    <section id="demo" class="py-24 bg-white relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-indigo-600 rounded-3xl p-8 md:p-16 shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-full bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
                
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6 relative z-10">Ready to transform your hospital?</h2>
                <p class="text-indigo-100 text-lg mb-10 relative z-10">Leave your contact details and our healthcare experts will give you a personalized demo of the MedSaaS platform.</p>
                
                @if(session('success'))
                    <div class="bg-cyan-400 text-indigo-900 p-4 rounded-xl mb-6 font-bold relative z-10">
                        {{ session('success') }}
                    </div>
                @endif
                
                <form action="{{ route('request_demo') }}" method="POST" class="relative z-10 flex flex-col md:flex-row gap-4 max-w-2xl mx-auto">
                    @csrf
                    <input type="text" name="hospital_name" placeholder="Your Hospital Name" class="flex-1 rounded-xl border-0 px-6 py-4 text-gray-900 focus:ring-2 focus:ring-cyan-400" required>
                    <input type="email" name="email" placeholder="Email Address" class="flex-1 rounded-xl border-0 px-6 py-4 text-gray-900 focus:ring-2 focus:ring-cyan-400" required>
                    <button type="submit" class="bg-cyan-400 hover:bg-cyan-300 text-indigo-900 font-bold px-8 py-4 rounded-xl transition-all shadow-lg hover:-translate-y-1">
                        Request Demo
                    </button>
                </form>
                
                <p class="mt-6 text-indigo-200 text-sm relative z-10 italic">No credit card required. Join 50+ hospitals already using MedSaaS.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                </div>
                <span class="font-bold text-xl text-white">Med<span class="text-indigo-400">SaaS</span></span>
            </div>
            <p class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} MedSaaS Platform. All rights reserved. Built for Indian Healthcare.
            </p>
            <div class="flex space-x-6">
                <a href="#" class="text-gray-400 hover:text-white transition-colors">Privacy</a>
                <a href="#" class="text-gray-400 hover:text-white transition-colors">Terms</a>
            </div>
        </div>
    </footer>

</body>
</html>
