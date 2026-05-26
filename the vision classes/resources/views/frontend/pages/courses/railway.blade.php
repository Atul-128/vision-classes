@extends('frontend.layouts.base')

@section('page-content')
    <!-- Hero Section (Premium Railway) -->
    <section class="relative min-h-[85vh] flex items-center bg-brand-dark overflow-hidden pt-20 pb-32">
        <img src="{{ $site_assets['course_upsc_hero_banner'] ?? 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80' }}" 
             class="absolute inset-0 w-full h-full object-cover opacity-20 filter grayscale" alt="Railway Banner" />
        <div class="absolute inset-0 bg-gradient-to-r from-brand-dark via-brand-dark/80 to-transparent"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <div class="scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 backdrop-blur-md mb-6 shadow-lg">
                    <span class="w-2 h-2 rounded-full bg-brand-orange animate-pulse"></span>
                    <span class="text-xs sm:text-sm font-black tracking-[0.2em] uppercase text-white/80">Admissions Open 2026</span>
                </div>
                
                <h1 class="font-heading text-5xl md:text-6xl lg:text-7xl font-black text-white leading-[1.1] mb-6 tracking-tight">
                    Master the <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">Railway</span><br />
                    With the Best.
                </h1>
                
                <p class="text-lg text-white/60 font-light mb-10 max-w-xl leading-relaxed border-l-2 border-brand-orange pl-6">
                    India's premier coaching institute for Civil Services. Comprehensive coverage, elite faculty, and a proven track record of producing top rankers.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-6">
                    <a href="#enroll" class="inline-flex items-center justify-center px-10 py-5 text-sm font-bold text-white bg-brand-orange shadow-solid-colored hover:-translate-y-1 transition-all uppercase tracking-widest">
                        Enroll Now
                        <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="#syllabus" class="inline-flex items-center justify-center px-10 py-5 text-sm font-bold text-white bg-transparent border-2 border-white/20 hover:bg-white hover:text-brand-dark transition-all uppercase tracking-widest">
                        Syllabus
                    </a>
                </div>
            </div>

            <div class="hidden lg:block scroll-reveal opacity-0 translate-x-12 transition-all duration-1000 relative group">
                <div class="absolute -inset-4 border-2 border-brand-cyan translate-x-4 translate-y-4"></div>
                <div class="relative z-10 bg-white p-2 shadow-solid">
                    <img src="{{ $site_assets['course_upsc_success_image'] ?? 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80' }}" alt="Success" class="w-full h-[500px] object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
                </div>
            </div>
        </div>
    </section>

    <!-- Key Info Bar -->
    <div class="relative z-20 -mt-12 max-w-7xl mx-auto px-6">
        <div class="bg-white border-2 border-brand-dark p-8 grid grid-cols-2 md:grid-cols-4 gap-8 shadow-solid scroll-reveal opacity-0 translate-y-8">
            <div class="flex flex-col items-center text-center">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Duration</span>
                <span class="font-heading font-black text-xl text-brand-dark">12 Months</span>
            </div>
            <div class="flex flex-col items-center text-center">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Learning Mode</span>
                <span class="font-heading font-black text-xl text-brand-dark">Hybrid</span>
            </div>
            <div class="flex flex-col items-center text-center">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Language</span>
                <span class="font-heading font-black text-xl text-brand-dark">Eng & Hin</span>
            </div>
            <div class="flex flex-col items-center text-center border-l-2 border-brand-orange/20 md:border-l-0">
                <span class="text-[10px] font-black text-brand-dark/40 uppercase tracking-widest mb-2">Next Batch</span>
                <span class="font-heading font-black text-xl text-brand-cyan">15 Oct</span>
            </div>
        </div>
    </div>

    <!-- Course Highlights -->
    <section class="py-24 bg-brand-bg">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8 scroll-reveal opacity-0 translate-y-8">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-brand-cyan font-bold tracking-widest uppercase text-sm mb-4">
                        <span class="w-8 h-0.5 bg-brand-cyan"></span> Course Value
                    </span>
                    <h2 class="font-heading text-4xl lg:text-5xl font-black text-brand-dark">Everything You Need <br/> to <span class="underline-gradient">Clear Railway</span></h2>
                </div>
                <p class="text-brand-dark/60 text-lg max-w-sm font-medium leading-relaxed">Our Foundation Course is meticulously designed from scratch to advanced levels.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Highlight 1 -->
                <div class="bg-white border border-brand-dark/10 p-8 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-8">
                    <div class="w-12 h-12 bg-brand-dark text-white flex items-center justify-center text-xl mb-6 rounded-sm">🎓</div>
                    <h3 class="text-xl font-bold text-brand-dark mb-4 font-heading">Expert Faculty</h3>
                    <p class="text-brand-dark/60 text-sm leading-relaxed">Learn from India's top educators, ex-bureaucrats, and subject matter experts with decades of experience.</p>
                </div>

                <!-- Highlight 2 -->
                <div class="bg-brand-orange border border-brand-dark/10 p-8 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-8 delay-100">
                    <div class="w-12 h-12 bg-white text-brand-orange flex items-center justify-center text-xl mb-6 rounded-sm">📖</div>
                    <h3 class="text-xl font-bold text-brand-dark mb-4 font-heading">Complete Coverage</h3>
                    <p class="text-brand-dark/80 text-sm leading-relaxed">360-degree coverage of GS Prelims, Mains, CSAT, and Current Affairs mapped precisely to the Railway syllabus.</p>
                </div>

                <!-- Highlight 3 -->
                <div class="bg-brand-cyan border border-brand-dark/10 p-8 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-8 delay-200 text-white">
                    <div class="w-12 h-12 bg-white text-brand-cyan flex items-center justify-center text-xl mb-6 rounded-sm">✍️</div>
                    <h3 class="text-xl font-bold text-white mb-4 font-heading">Daily Practice</h3>
                    <p class="text-white/80 text-sm leading-relaxed">Daily MCQ practice for Prelims and structured Answer Writing practice for Mains with expert evaluation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Syllabus Accordion -->
    <section id="syllabus" class="py-24 bg-white border-t border-brand-dark/10">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16 scroll-reveal opacity-0 translate-y-8">
                <h2 class="font-heading text-4xl lg:text-5xl font-black text-brand-dark mb-4">Detailed Syllabus</h2>
                <p class="text-brand-dark/60 text-lg">Structured modules aligned exactly with the Railway pattern.</p>
            </div>

            <div class="space-y-4 border-t-2 border-brand-dark">
                <!-- Phase 1 -->
                <div class="border-b-2 border-brand-dark scroll-reveal opacity-0 translate-y-8">
                    <button class="faq-button w-full text-left py-6 flex justify-between items-center focus:outline-none group">
                        <span class="font-heading text-xl md:text-2xl font-bold text-brand-dark group-hover:text-brand-orange transition-colors">
                            Phase 1: Prelims (GS + CSAT)
                        </span>
                        <span class="faq-icon transform transition-transform duration-300 text-brand-orange text-3xl font-light">
                            +
                        </span>
                    </button>
                    <div class="faq-answer">
                        <div class="pb-6 text-brand-dark/70 font-medium leading-relaxed border-l-2 border-brand-orange pl-4 ml-2 mb-4">
                            <p class="mb-3"><strong>GS Paper I:</strong> History, Geography, Polity, Economy, Environment, and General Science.</p>
                            <p><strong>GS Paper II (CSAT):</strong> Comprehension, Logical Reasoning, Analytical Ability, Basic Numeracy.</p>
                        </div>
                    </div>
                </div>

                <!-- Phase 2 -->
                <div class="border-b-2 border-brand-dark scroll-reveal opacity-0 translate-y-8 delay-100">
                    <button class="faq-button w-full text-left py-6 flex justify-between items-center focus:outline-none group">
                        <span class="font-heading text-xl md:text-2xl font-bold text-brand-dark group-hover:text-brand-orange transition-colors">
                            Phase 2: Mains (GS I-IV + Essay)
                        </span>
                        <span class="faq-icon transform transition-transform duration-300 text-brand-orange text-3xl font-light">
                            +
                        </span>
                    </button>
                    <div class="faq-answer">
                        <div class="pb-6 text-brand-dark/70 font-medium leading-relaxed border-l-2 border-brand-orange pl-4 ml-2 mb-4">
                            <p>Complete coverage of all 4 General Studies papers along with dedicated sessions for Essay writing and current issues.</p>
                        </div>
                    </div>
                </div>

                <!-- Phase 3 -->
                <div class="border-b-2 border-brand-dark scroll-reveal opacity-0 translate-y-8 delay-200">
                    <button class="faq-button w-full text-left py-6 flex justify-between items-center focus:outline-none group">
                        <span class="font-heading text-xl md:text-2xl font-bold text-brand-dark group-hover:text-brand-orange transition-colors">
                            Phase 3: Interview Guidance
                        </span>
                        <span class="faq-icon transform transition-transform duration-300 text-brand-orange text-3xl font-light">
                            +
                        </span>
                    </button>
                    <div class="faq-answer">
                        <div class="pb-6 text-brand-dark/70 font-medium leading-relaxed border-l-2 border-brand-orange pl-4 ml-2 mb-4">
                            <p>DAF analysis, personality development, and mock interviews with retired civil servants and senior mentors.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Request Counseling -->
    <section id="enroll" class="py-24 bg-brand-bg relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-brand-dark p-12 lg:p-20 shadow-solid relative overflow-hidden scroll-reveal opacity-0 translate-y-12 transition-all duration-1000">
                <div class="absolute -bottom-10 -left-10 font-heading text-[12rem] font-black text-white/5 pointer-events-none select-none">Railway</div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 relative z-10 items-center">
                    <div>
                        <h2 class="font-heading text-4xl lg:text-6xl font-black text-white mb-8 leading-tight">
                            Start Your Journey <br/> <span class="text-brand-orange">to Mussoorie.</span>
                        </h2>
                        <p class="text-white/40 text-lg mb-8 leading-relaxed">
                            Book a free 1-on-1 counseling session with our Railway experts. Limited seats for the upcoming foundation batch.
                        </p>
                        <div class="flex flex-col gap-4 text-white/80 font-bold uppercase tracking-widest text-xs">
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 bg-brand-orange flex items-center justify-center rounded-full text-brand-dark">✓</span>
                                Personalized Strategy Creation
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 bg-brand-orange flex items-center justify-center rounded-full text-brand-dark">✓</span>
                                Detailed Syllabus Roadmap
                            </div>
                        </div>
                    </div>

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
                </div>
            </div>
        </div>
    </section>
@endsection
