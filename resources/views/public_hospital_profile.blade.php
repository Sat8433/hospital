<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $hospital->name }} | Modern Healthcare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('build/assets/app-Dem_dfcx.css') }}">
    <script src="{{ asset('build/assets/app-BXDIKfr3.js') }}" defer></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .hero-gradient {
            background: linear-gradient(135deg, #6366f1 0%, #06b6d4 100%);
        }
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }
        .animate-slide-up {
            opacity: 0;
            transform: translateY(30px);
            animation: slideUp 0.8s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-900 overflow-x-hidden">

    <!-- Top Navigation -->
    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <span class="font-bold text-xl tracking-tight">{{ $hospital->name }}</span>
            </div>
            <div class="hidden md:flex gap-8 font-semibold text-slate-600">
                <a href="#about" class="hover:text-indigo-600 transition-colors">About</a>
                <a href="#doctors" class="hover:text-indigo-600 transition-colors">Doctors</a>
                <a href="#contact" class="hover:text-indigo-600 transition-colors">Contact</a>
            </div>
            <a href="tel:{{ $hospital->contact_number }}" class="bg-indigo-600 text-white px-6 py-2.5 rounded-full font-bold shadow-lg shadow-indigo-100 hover:scale-105 transition-transform">
                Call Hospital
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 md:pt-48 md:pb-40 hero-gradient text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:20px_20px]"></div>
        <div class="max-w-7xl mx-auto px-6 relative z-10 grid md:grid-cols-2 items-center gap-16">
            <div class="animate-fade-in">
                <span class="inline-block px-4 py-1.5 bg-white/20 backdrop-blur-md rounded-full text-sm font-bold tracking-widest uppercase mb-6 border border-white/30">Trusted Healthcare Provider</span>
                <h1 class="text-5xl md:text-7xl font-extrabold leading-tight mb-8">
                    Your Health is Our <br/> <span class="text-cyan-200 underline decoration-cyan-400 underline-offset-8">First Priority</span>
                </h1>
                <p class="text-xl text-indigo-100 mb-10 max-w-xl leading-relaxed">
                    Welcome to {{ $hospital->name }}. We combine advanced medical technology with compassionate care to deliver excellence in every treatment.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#doctors" class="bg-white text-indigo-600 px-8 py-4 rounded-2xl font-bold text-lg shadow-2xl hover:bg-slate-50 transition-colors">Find a Doctor</a>
                    <a href="#about" class="glass px-8 py-4 rounded-2xl font-bold text-lg hover:bg-white/20 transition-colors">Learn More</a>
                </div>
            </div>
            <div class="hidden md:block animate-slide-up" style="animation-delay: 0.2s">
                <div class="relative">
                    <div class="absolute -inset-4 bg-white/10 rounded-[3rem] blur-2xl"></div>
                    <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=2053&auto=format&fit=crop" alt="Modern Hospital" class="rounded-[3rem] shadow-2xl relative z-10 border-4 border-white/20">
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Stats Section -->
    <section class="py-12 bg-white border-b border-slate-100 relative z-30 -mt-12 mx-6 max-w-7xl lg:mx-auto rounded-3xl shadow-xl shadow-slate-200/50">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 px-8">
            <div class="text-center group">
                <div class="text-4xl font-extrabold text-indigo-600 mb-1" id="stat-patients">10k+</div>
                <div class="text-slate-500 font-semibold uppercase text-xs tracking-widest">Happy Patients</div>
            </div>
            <div class="text-center group">
                <div class="text-4xl font-extrabold text-indigo-600 mb-1" id="stat-doctors">{{ $doctors->count() }}+</div>
                <div class="text-slate-500 font-semibold uppercase text-xs tracking-widest">Specialists</div>
            </div>
            <div class="text-center group">
                <div class="text-4xl font-extrabold text-indigo-600 mb-1">24/7</div>
                <div class="text-slate-500 font-semibold uppercase text-xs tracking-widest">Emergency Care</div>
            </div>
            <div class="text-center group">
                <div class="text-4xl font-extrabold text-indigo-600 mb-1">15+</div>
                <div class="text-slate-500 font-semibold uppercase text-xs tracking-widest">Years Exp.</div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="order-2 md:order-1">
                <div class="grid grid-cols-2 gap-4">
                    <img src="https://images.unsplash.com/photo-1581056771107-24ca5f033842?q=80&w=2070&auto=format&fit=crop" class="rounded-3xl shadow-lg mt-8" alt="Medical Lab">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=2080&auto=format&fit=crop" class="rounded-3xl shadow-lg" alt="Surgery Room">
                </div>
            </div>
            <div class="order-1 md:order-2">
                <h2 class="text-4xl font-bold mb-8 text-slate-900 leading-tight">State-of-the-art Medical Care for Everyone</h2>
                <p class="text-lg text-slate-600 leading-relaxed mb-8">
                    {{ $hospital->name }} is more than just a hospital; it is a center of hope and healing. Located at <span class="font-bold text-indigo-600">{{ $hospital->address ?? 'our modern facility' }}</span>, we provide comprehensive medical services under one roof.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3 text-slate-700 font-semibold">
                        <div class="w-6 h-6 bg-green-100 text-green-600 rounded-full flex items-center justify-center">✓</div> Fully Digital Records & Billing
                    </li>
                    <li class="flex items-center gap-3 text-slate-700 font-semibold">
                        <div class="w-6 h-6 bg-green-100 text-green-600 rounded-full flex items-center justify-center">✓</div> Qualified & Compassionate Staff
                    </li>
                    <li class="flex items-center gap-3 text-slate-700 font-semibold">
                        <div class="w-6 h-6 bg-green-100 text-green-600 rounded-full flex items-center justify-center">✓</div> Modern Diagnostic Laboratory
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Doctors Section -->
    <section id="doctors" class="py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-slate-900 mb-4">Meet Our Specialists</h2>
                <p class="text-slate-500 text-lg">Experienced doctors dedicated to your recovery.</p>
            </div>
            
            @if($doctors->isEmpty())
                <div class="bg-white rounded-3xl p-16 text-center text-slate-400 shadow-sm border border-slate-100">
                    <svg class="w-16 h-16 mx-auto mb-4 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <p class="text-xl">Our doctor directory is currently being updated.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($doctors as $doctor)
                        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 group">
                            <div class="w-20 h-20 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-900 mb-1">Dr. {{ $doctor->name }}</h3>
                            <p class="text-indigo-600 font-bold uppercase text-xs tracking-widest mb-4">{{ $doctor->specialization }}</p>
                            <p class="text-slate-500 mb-6 flex items-center gap-2 text-sm">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $doctor->availability }}
                            </p>
                            <a href="tel:{{ $hospital->contact_number }}" class="w-full inline-block text-center border-2 border-slate-100 text-slate-600 font-bold py-3 rounded-xl hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-all">
                                Consult Now
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Interactive CTA / Contact Section -->
    <section id="contact" class="py-24 px-6 max-w-7xl mx-auto">
        <div class="bg-indigo-900 rounded-[3rem] p-8 md:p-20 text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-white/10 to-transparent"></div>
            <div class="grid md:grid-cols-2 gap-16 relative z-10 items-center">
                <div>
                    <h2 class="text-4xl md:text-5xl font-extrabold mb-8">Ready to visit us?</h2>
                    <div class="space-y-8">
                        <div class="flex items-center gap-6">
                            <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center border border-white/20">
                                <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <p class="text-indigo-300 font-bold uppercase text-xs tracking-widest">Call Us</p>
                                <p class="text-2xl font-bold">{{ $hospital->contact_number }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-6">
                            <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center border border-white/20">
                                <svg class="w-6 h-6 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-indigo-300 font-bold uppercase text-xs tracking-widest">Location</p>
                                <p class="text-2xl font-bold">{{ $hospital->address ?? 'Medical Square, City' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-[2rem] p-8 text-slate-900 shadow-2xl">
                    <h3 class="text-2xl font-bold mb-6">Quick Appointment</h3>
                    <form action="#" onsubmit="event.preventDefault(); alert('Request sent! Hospital will call you back.');">
                        <div class="space-y-4">
                            <input type="text" placeholder="Patient Name" class="w-full rounded-xl border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-600 transition-all" required>
                            <input type="tel" placeholder="Phone Number" class="w-full rounded-xl border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-600 transition-all" required>
                            <select class="w-full rounded-xl border-slate-200 px-4 py-3 focus:ring-2 focus:ring-indigo-600 transition-all">
                                <option>Select Department</option>
                                <option>General Consultation</option>
                                <option>Cardiology</option>
                                <option>Pediatrics</option>
                            </select>
                            <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all">
                                Book Now
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-slate-100 text-center">
        <p class="text-slate-400 text-sm font-semibold">
            &copy; {{ date('Y') }} {{ $hospital->name }}. Proudly powered by <span class="text-indigo-600">MedSaaS</span>.
        </p>
    </footer>

    <script>
        // Simple scroll reveal or stat counter could be added here
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('shadow-md');
            } else {
                nav.classList.remove('shadow-md');
            }
        });
    </script>
</body>
</html>
