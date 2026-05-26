@extends('frontend.layouts.base')

@section('page-content')
    <!-- Hero Section (Premium CGL/JEE) -->
    <section class="relative min-h-[85vh] flex items-center bg-brand-dark overflow-hidden pt-20 pb-32">
        <div class="absolute inset-0 bg-gradient-to-br from-brand-cyan/20 via-brand-dark to-brand-orange/20 opacity-40"></div>
        
        <!-- Science Accents -->
        <div class="absolute top-[15%] right-[10%] text-brand-orange/5 text-[12rem] font-black scroll-reveal opacity-0 translate-x-12 transition-all duration-1000 select-none">H₂O</div>
        <div class="absolute bottom-[10%] left-[5%] text-brand-cyan/5 text-[10rem] font-black scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000 select-none">DNA</div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 flex flex-col items-center text-center">
            <div class="scroll-reveal opacity-0 translate-y-8 transition-all duration-1000">
                <div class="flex flex-wrap justify-center gap-3 mb-8">
                    <span class="inline-flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 backdrop-blur-md shadow-lg">
                        <span class="w-2 h-2 bg-teal-400 animate-pulse"></span>
                        <span class="text-[10px] font-black tracking-[0.3em] uppercase text-white/80">Staff Selection Commission</span>
                    </span>
                </div>
                
                <h1 class="font-heading text-5xl md:text-7xl font-black text-white tracking-tight leading-[1.1] mb-6">
                    Crack <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">CGL</span><br/> With Top Rank
                </h1>
                
                <p class="text-lg md:text-xl text-white/60 font-light mb-10 max-w-2xl mx-auto leading-relaxed border-l-2 border-brand-orange pl-6">
                    India's most trusted coaching institute for SSC CGL entrance exams. Expert faculty, advanced curriculum, and proven results.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="#enroll" class="inline-flex items-center justify-center px-10 py-5 text-sm font-bold text-white bg-brand-orange shadow-solid hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all uppercase tracking-widest">
                        Enroll Now
                        <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="#syllabus" class="inline-flex items-center justify-center px-10 py-5 text-sm font-bold text-white bg-transparent border-2 border-white/20 hover:bg-white hover:text-brand-dark transition-all uppercase tracking-widest">
                        Brochure
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Bar -->
    <div class="relative z-20 -mt-12 max-w-6xl mx-auto px-6">
        <div class="bg-white border-2 border-brand-dark p-8 grid grid-cols-2 md:grid-cols-4 gap-8 shadow-solid scroll-reveal opacity-0 translate-y-8">
            <div class="flex flex-col items-center text-center">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Program</span>
                <span class="font-heading font-black text-xl text-brand-dark">1-2 Year</span>
            </div>
            <div class="flex flex-col items-center text-center">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Mode</span>
                <span class="font-heading font-black text-xl text-brand-dark">Hybrid</span>
            </div>
            <div class="flex flex-col items-center text-center">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Success Rate</span>
                <span class="font-heading font-black text-xl text-brand-cyan">95%</span>
            </div>
            <div class="flex flex-col items-center text-center border-l-2 border-brand-orange/20 md:border-l-0">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Next Batch</span>
                <span class="font-heading font-black text-xl text-brand-orange">Monday</span>
            </div>
        </div>
    </div>

    <!-- Subjects Grid -->
    <section class="py-24 bg-brand-bg">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8 scroll-reveal opacity-0 translate-y-8">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-brand-orange font-bold tracking-widest uppercase text-sm mb-4">
                        <span class="w-8 h-0.5 bg-brand-orange"></span> core curriculum
                    </span>
                    <h2 class="font-heading text-4xl lg:text-5xl font-black text-brand-dark">Master the <span class="underline-gradient from-brand-orange to-brand-cyan">Sciences</span></h2>
                </div>
                <p class="text-brand-dark/60 text-lg max-w-sm font-medium leading-relaxed">In-depth mastery of core subjects for absolute exam dominance.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Physics -->
                <div class="bg-white border-2 border-brand-dark p-8 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-8">
                    <div class="w-16 h-16 bg-brand-orange/10 text-brand-orange rounded-full flex items-center justify-center text-2xl mb-6">⚡</div>
                    <h3 class="font-heading font-black text-xl text-brand-dark mb-4">PHYSICS</h3>
                    <p class="text-brand-dark/60 text-xs font-bold leading-relaxed">Mechanics, Electromagnetism, Optics, Modern Physics.</p>
                </div>
                <!-- Chemistry -->
                <div class="bg-brand-orange border-2 border-brand-dark p-8 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-8 delay-100">
                    <div class="w-16 h-16 bg-white text-brand-orange rounded-full flex items-center justify-center text-2xl mb-6">🧪</div>
                    <h3 class="font-heading font-black text-xl text-white mb-4">CHEMISTRY</h3>
                    <p class="text-white/80 text-xs font-bold leading-relaxed">Physical, Organic, and Inorganic Chemistry concepts.</p>
                </div>
                <!-- Biology -->
                <div class="bg-white border-2 border-brand-dark p-8 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-8 delay-200">
                    <div class="w-16 h-16 bg-brand-cyan/10 text-brand-cyan rounded-full flex items-center justify-center text-2xl mb-6">🧬</div>
                    <h3 class="font-heading font-black text-xl text-brand-dark mb-4">BIOLOGY</h3>
                    <p class="text-brand-dark/60 text-xs font-bold leading-relaxed">Botany, Zoology, Genetics, Human Physiology.</p>
                </div>
                <!-- GD -->
                <div class="bg-brand-dark border-2 border-brand-dark p-8 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-8 delay-300">
                    <div class="w-16 h-16 bg-white text-brand-dark rounded-full flex items-center justify-center text-2xl mb-6">ƒ</div>
                    <h3 class="font-heading font-black text-xl text-white mb-4">GD</h3>
                    <p class="text-white/80 text-xs font-bold leading-relaxed">Calculus, Algebra, Coordinate Geometry, Vectors.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div class="scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000">
                    <h2 class="font-heading text-4xl lg:text-6xl font-black text-brand-dark mb-8 leading-tight">
                        Built for <br/> <span class="text-brand-cyan">Results.</span>
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h4 class="font-black text-sm uppercase tracking-widest text-brand-dark mb-2">AITS Test Series</h4>
                            <p class="text-brand-dark/60 text-xs leading-relaxed">National level ranking and performance analytics.</p>
                        </div>
                        <div>
                            <h4 class="font-black text-sm uppercase tracking-widest text-brand-dark mb-2">Smart Modules</h4>
                            <p class="text-brand-dark/60 text-xs leading-relaxed">Material revised matching the latest NTA patterns.</p>
                        </div>
                        <div>
                            <h4 class="font-black text-sm uppercase tracking-widest text-brand-dark mb-2">24/7 Doubts</h4>
                            <p class="text-brand-dark/60 text-xs leading-relaxed">Dedicated app support for instant query resolution.</p>
                        </div>
                        <div>
                            <h4 class="font-black text-sm uppercase tracking-widest text-brand-dark mb-2">Mentorship</h4>
                            <p class="text-brand-dark/60 text-xs leading-relaxed">1-on-1 guidance by ex-IITians and Medical pros.</p>
                        </div>
                    </div>
                </div>
                <div class="relative scroll-reveal opacity-0 translate-x-12 transition-all duration-1000">
                    <div class="absolute -inset-4 border-2 border-brand-orange translate-x-4 translate-y-4"></div>
                    <img src="{{ $site_assets['course_neet_student_image'] ?? 'https://images.unsplash.com/photo-1576089172869-4f5f6f315620?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80' }}" alt="Medical Student" class="relative z-10 w-full h-[500px] object-cover grayscale hover:grayscale-0 transition-all duration-700 shadow-solid">
                </div>
            </div>
        </div>
    </section>

    <!-- Enrollment CTA -->
    <section id="enroll" class="py-24 bg-brand-orange relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10 scroll-reveal opacity-0 translate-y-8">
            <h2 class="font-heading text-4xl lg:text-5xl font-black text-brand-dark mb-8">
                Your <span class="text-white">Future</span> Starts Now.
            </h2>
            <!-- Form -->
                <div class="bg-white p-8 lg:p-12 border-4 border-brand-dark shadow-solid-colored scroll-reveal opacity-0 translate-x-12 transition-all duration-1000">
                    <h3 class="font-heading text-2xl font-black text-brand-dark mb-8 uppercase tracking-widest">Send Message</h3>
                    <form action="{{ route('enroll.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Full Name</label>
                                <input type="text" name="name" required class="w-full px-5 py-4 bg-brand-bg border-2 border-brand-dark/10 focus:border-brand-orange outline-none font-bold text-brand-dark transition-all">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Phone Number</label>
                                <input type="tel" name="phone" required class="w-full px-5 py-4 bg-brand-bg border-2 border-brand-dark/10 focus:border-brand-orange outline-none font-bold text-brand-dark transition-all">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Email Address</label>
                            <input type="email" name="email" required class="w-full px-5 py-4 bg-brand-bg border-2 border-brand-dark/10 focus:border-brand-orange outline-none font-bold text-brand-dark transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Interested Course</label>
                            <select name="course" required class="w-full px-5 py-4 bg-brand-bg border-2 border-brand-dark/10 focus:border-brand-orange outline-none font-bold text-brand-dark transition-all appearance-none">
                                <option value="" disabled selected>Select a course</option>
                                <option value="Railway GS Foundation">Railway GS Foundation Course</option>
                                <option value="GD Optional">GD Optional</option>
                                <option value="SSC CGL">CGL Program</option>
                                <option value="Test Series">Test Series</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full py-5 bg-brand-dark text-white font-black uppercase tracking-[0.2em] text-sm hover:bg-brand-orange transition-all shadow-solid hover:translate-x-1 hover:translate-y-1 hover:shadow-none">
                            Submit Message
                        </button>
                    </form>
        </div>
    </section>
@endsection
