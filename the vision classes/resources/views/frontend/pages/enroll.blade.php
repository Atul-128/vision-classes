@extends('frontend.layouts.base')

@section('page-content')
    <!-- Enroll Page Hero & Form -->
    <section class="relative py-24 lg:py-32 bg-brand-bg overflow-hidden">
        <!-- Background Accents -->
        <div class="absolute top-0 right-0 w-[40%] h-[60%] bg-brand-orange/5 -rotate-12 translate-x-1/4 -translate-y-1/4"></div>
        <div class="absolute bottom-0 left-0 w-[40%] h-[60%] bg-brand-cyan/5 rotate-12 -translate-x-1/4 translate-y-1/4"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                
                <!-- Left Content -->
                <div class="scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000">
                    <span class="inline-flex items-center px-4 py-1.5 bg-brand-dark text-white font-black text-[10px] tracking-[0.3em] uppercase rounded-sm mb-8">
                        Admissions Open 2026
                    </span>
                    
                    <h1 class="font-heading text-5xl md:text-7xl font-black text-brand-dark leading-[1.1] mb-8 tracking-tighter uppercase">
                        Forge Your <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">Success Path.</span>
                    </h1>
                    
                    <p class="text-lg text-brand-dark/70 font-medium mb-12 max-w-lg leading-relaxed border-l-4 border-brand-orange pl-6">
                        Join India's most dedicated Railway coaching institute. We don't just provide lessons; we build the officers of tomorrow.
                    </p>

                    <div class="space-y-6 mb-12">
                        <div class="flex items-center gap-4 group">
                            <div class="w-12 h-12 bg-white border-2 border-brand-dark flex items-center justify-center shadow-solid group-hover:bg-brand-orange group-hover:text-white transition-all">
                                🎖️
                            </div>
                            <span class="font-heading font-black text-brand-dark uppercase tracking-wide text-sm">Expert Faculty Mentorship</span>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <div class="w-12 h-12 bg-white border-2 border-brand-dark flex items-center justify-center shadow-solid group-hover:bg-brand-cyan group-hover:text-white transition-all">
                                📝
                            </div>
                            <span class="font-heading font-black text-brand-dark uppercase tracking-wide text-sm">Rigorous Answer Writing</span>
                        </div>
                        <div class="flex items-center gap-4 group">
                            <div class="w-12 h-12 bg-white border-2 border-brand-dark flex items-center justify-center shadow-solid group-hover:bg-brand-dark group-hover:text-white transition-all">
                                📈
                            </div>
                            <span class="font-heading font-black text-brand-dark uppercase tracking-wide text-sm">Personalized Growth Tracking</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8 pt-10 border-t-2 border-brand-dark/10">
                        <div>
                            <p class="font-heading text-4xl font-black text-brand-dark"><span class="counter" data-target="500">0</span>+</p>
                            <p class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mt-1">Total Selections</p>
                        </div>
                        <div>
                            <p class="font-heading text-4xl font-black text-brand-orange"><span class="counter" data-target="100">0</span>+</p>
                            <p class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mt-1">AIR Top 100</p>
                        </div>
                    </div>
                </div>

                <!-- Right Form (Neo-Brutalist Box) -->
                <div class="scroll-reveal opacity-0 translate-x-12 transition-all duration-1000">
                    <div class="relative">
                        <div class="absolute inset-0 bg-brand-dark translate-x-4 translate-y-4"></div>
                        <div class="relative bg-white border-4 border-brand-dark p-8 md:p-12">
                            <h3 class="font-heading text-3xl font-black text-brand-dark mb-2 uppercase tracking-tight">Admission Form</h3>
                            <p class="text-brand-dark/50 text-sm font-bold mb-10 uppercase tracking-widest">Start your transformation today</p>

                            <form action="{{ route('enroll.store') }}" method="POST" class="space-y-6">
                                @csrf
                                
                                <div>
                                    <label class="block text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Full Name</label>
                                    <input type="text" name="name" required class="w-full px-5 py-4 bg-brand-bg border-2 border-brand-dark/10 focus:border-brand-orange outline-none font-bold text-brand-dark transition-all" placeholder="E.G. RAHUL VERMA">
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Phone Number</label>
                                        <input type="tel" name="phone" required class="w-full px-5 py-4 bg-brand-bg border-2 border-brand-dark/10 focus:border-brand-orange outline-none font-bold text-brand-dark transition-all" placeholder="+91 00000 00000">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Email Address</label>
                                        <input type="email" name="email" required class="w-full px-5 py-4 bg-brand-bg border-2 border-brand-dark/10 focus:border-brand-orange outline-none font-bold text-brand-dark transition-all" placeholder="EMAIL@EXAMPLE.COM">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Interested Course</label>
                                    <div class="relative">
                                        <select name="course" required class="w-full px-5 py-4 bg-brand-bg border-2 border-brand-dark/10 focus:border-brand-orange outline-none font-bold text-brand-dark transition-all appearance-none">
                                            <option value="" disabled selected>SELECT A COURSE</option>
                                            <option value="Railway GS Foundation">Railway GS FOUNDATION</option>
                                            <option value="GD Optional">GD OPTIONAL</option>
                                            <option value="SSC CGL">CGL PROGRAM</option>
                                            <option value="Test Series">TEST SERIES / MENTORSHIP</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-brand-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="w-full py-6 bg-brand-dark text-white font-black uppercase tracking-[0.2em] text-sm shadow-solid hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all mt-4">
                                    Secure Admission
                                </button>
                            </form>

                            <p class="text-center text-[10px] font-black text-brand-dark/30 uppercase mt-8 tracking-[0.2em]">
                                Our counselors will contact you within 24 hours.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
