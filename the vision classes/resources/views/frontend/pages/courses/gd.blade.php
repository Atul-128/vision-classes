@extends('frontend.layouts.base')

@section('page-content')
    <!-- Hero Section (Premium GD) -->
    <section class="relative min-h-[85vh] flex items-center bg-brand-dark overflow-hidden pt-20 pb-32">
        <img src="{{ $site_assets['course_maths_hero_banner'] ?? 'https://images.unsplash.com/photo-1509228468518-180dd4864904?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80' }}" 
             class="absolute inset-0 w-full h-full object-cover opacity-20 filter grayscale" alt="GD Banner" />
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-950 via-brand-dark to-blue-950 opacity-40"></div>
        
        <!-- Mathematical Accents -->
        <div class="absolute top-[20%] left-[10%] text-white/5 font-serif text-8xl scroll-reveal opacity-0 -translate-y-12">∫</div>
        <div class="absolute top-[60%] left-[5%] text-white/5 font-serif text-7xl scroll-reveal opacity-0 -translate-y-12 delay-100">∑</div>
        <div class="absolute top-[30%] right-[15%] text-white/5 font-serif text-9xl scroll-reveal opacity-0 -translate-y-12 delay-200">π</div>
        <div class="absolute bottom-[20%] right-[10%] text-white/5 font-serif text-7xl scroll-reveal opacity-0 -translate-y-12 delay-300">∞</div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 text-center flex flex-col items-center">
            <div class="scroll-reveal opacity-0 translate-y-8 transition-all duration-1000">
                <span class="inline-flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 backdrop-blur-md mb-8 shadow-lg">
                    <span class="w-2 h-2 bg-brand-orange animate-pulse"></span>
                    <span class="text-[10px] font-black tracking-[0.3em] uppercase text-white/80">Analytical Excellence</span>
                </span>
                
                <h1 class="font-heading text-5xl md:text-7xl font-black text-white tracking-tight leading-[1.1] mb-6">
                    GD <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">Foundation</span> Course
                </h1>
                
                <p class="text-lg md:text-xl text-white/60 font-light mb-10 max-w-2xl mx-auto leading-relaxed">
                    Build robust analytical skills and conquer advanced GD from the ground up. Perfect for civil services aspirants targeting top ranks.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="#enroll" class="inline-flex items-center justify-center px-10 py-5 text-sm font-bold text-white bg-brand-orange shadow-solid-colored hover:-translate-y-1 transition-all uppercase tracking-widest">
                        Enroll Now
                        <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="#syllabus" class="inline-flex items-center justify-center px-10 py-5 text-sm font-bold text-white bg-transparent border-2 border-white/20 hover:bg-white hover:text-brand-dark transition-all uppercase tracking-widest">
                        Syllabus
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Grid -->
    <div class="relative z-20 -mt-12 max-w-5xl mx-auto px-6">
        <div class="bg-white border-2 border-brand-dark p-8 grid grid-cols-2 md:grid-cols-4 gap-8 shadow-solid scroll-reveal opacity-0 translate-y-8">
            <div class="flex flex-col items-center text-center">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Duration</span>
                <span class="font-heading font-black text-xl text-brand-dark">8 Months</span>
            </div>
            <div class="flex flex-col items-center text-center">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Mode</span>
                <span class="font-heading font-black text-xl text-brand-dark">Hybrid</span>
            </div>
            <div class="flex flex-col items-center text-center">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Language</span>
                <span class="font-heading font-black text-xl text-brand-dark">Eng & Hin</span>
            </div>
            <div class="flex flex-col items-center text-center border-l-2 border-brand-orange/20 md:border-l-0">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Starts On</span>
                <span class="font-heading font-black text-xl text-brand-cyan">Mon</span>
            </div>
        </div>
    </div>

    <!-- Curriculum Highlights -->
    <section class="py-24 bg-brand-bg">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 scroll-reveal opacity-0 translate-y-8">
                <span class="text-brand-orange font-black tracking-[0.3em] uppercase text-[10px] mb-3 block">What You Will Learn</span>
                <h2 class="font-heading text-4xl lg:text-5xl font-black text-brand-dark">Curriculum <span class="underline-gradient">Highlights</span></h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                <!-- Card 1 -->
                <div class="bg-white border-2 border-brand-dark p-10 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-8">
                    <div class="w-12 h-12 bg-brand-dark text-white flex items-center justify-center text-xl mb-6 font-serif">x²</div>
                    <h3 class="text-xl font-bold text-brand-dark mb-4 font-heading uppercase tracking-wider">Abstract Algebra</h3>
                    <p class="text-brand-dark/60 text-sm leading-relaxed">Groups, rings, fields, and vector spaces covered from the absolute basics to theorem proofs.</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-brand-orange border-2 border-brand-dark p-10 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-8 delay-100">
                    <div class="w-12 h-12 bg-white text-brand-orange flex items-center justify-center text-xl mb-6 font-serif font-black">∫</div>
                    <h3 class="text-xl font-bold text-brand-dark mb-4 font-heading uppercase tracking-wider">Real Analysis</h3>
                    <p class="text-brand-dark/80 text-sm leading-relaxed">Limits, continuity, differentiability, Riemann integral, and advanced calculus techniques.</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white border-2 border-brand-dark p-10 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-8 delay-200">
                    <div class="w-12 h-12 bg-brand-dark text-white flex items-center justify-center text-xl mb-6 font-serif">∆</div>
                    <h3 class="text-xl font-bold text-brand-dark mb-4 font-heading uppercase tracking-wider">3D Geometry</h3>
                    <p class="text-brand-dark/60 text-sm leading-relaxed">Analytical geometry of three dimensions including planes, straight lines, spheres, and cones.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Methodology -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row gap-16 items-center">
                <div class="lg:w-1/2 scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000">
                    <h2 class="font-heading text-4xl lg:text-5xl font-black text-brand-dark mb-8">Master Math <br/> <span class="text-brand-cyan">Logically.</span></h2>
                    <p class="text-brand-dark/60 text-lg mb-8 leading-relaxed">GD is a high-scoring and highly predictable optional subject. Our foundation course bridges the gap between basic understanding and advanced problem-solving.</p>
                    
                    <div class="space-y-6">
                        <div class="flex gap-4 p-4 bg-brand-bg border border-brand-dark/5">
                            <span class="text-brand-orange font-black">01.</span>
                            <p class="text-sm font-bold text-brand-dark uppercase tracking-wider">Concept Derivation focus</p>
                        </div>
                        <div class="flex gap-4 p-4 bg-brand-bg border border-brand-dark/5">
                            <span class="text-brand-orange font-black">02.</span>
                            <p class="text-sm font-bold text-brand-dark uppercase tracking-wider">Graded Daily practice</p>
                        </div>
                        <div class="flex gap-4 p-4 bg-brand-bg border border-brand-dark/5">
                            <span class="text-brand-orange font-black">03.</span>
                            <p class="text-sm font-bold text-brand-dark uppercase tracking-wider">Step-Marking Strategies</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 scroll-reveal opacity-0 translate-x-12 transition-all duration-1000 relative">
                    <div class="absolute -inset-4 border-2 border-brand-orange translate-x-4 translate-y-4"></div>
                    <div class="relative bg-brand-dark p-12 shadow-solid text-white aspect-square flex flex-col justify-center overflow-hidden">
                        <!-- Dynamic Background Image -->
                        <img src="{{ $site_assets['course_maths_methodology_image'] ?? 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80' }}" class="absolute inset-0 w-full h-full object-cover opacity-40 mix-blend-luminosity filter grayscale" alt="Methodology Background">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/50 to-transparent"></div>
                        
                        <div class="relative z-10">
                            <p class="font-serif text-3xl md:text-4xl mb-8 leading-relaxed italic text-white/90 drop-shadow-md">
                                "The beauty of GD is that once you understand the why, the how becomes effortless."
                            </p>
                            <div class="h-0.5 w-20 bg-brand-orange mb-4"></div>
                            <p class="font-heading font-black uppercase tracking-[0.3em] text-xs">The Vision Classes Methodology</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section id="enroll" class="py-24 bg-brand-orange relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10 scroll-reveal opacity-0 translate-y-8">
            <h2 class="font-heading text-4xl lg:text-5xl font-black text-brand-dark mb-8">
                Ready to <span class="text-white">Conquer Math?</span>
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
