@extends('frontend.layouts.base')

@section('page-content')
    <!-- Hero Section (Premium Aesthetic) -->
    <section class="relative w-full h-[60vh] min-h-[400px] overflow-hidden bg-brand-dark">
        <img src="{{ $site_assets['about_hero_banner'] ?? 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80' }}" 
             class="absolute inset-0 w-full h-full object-cover opacity-40 filter grayscale" alt="About Us Banner" />
        <div class="absolute inset-0 bg-gradient-to-b from-brand-dark/60 via-brand-dark to-brand-dark"></div>
        
        <div class="relative z-10 h-full max-w-7xl mx-auto px-6 flex flex-col justify-center items-center text-center">
            <span class="inline-block mb-6 px-4 py-1.5 bg-brand-orange text-white font-bold text-xs tracking-widest uppercase rounded-sm scroll-reveal opacity-0 translate-y-4">
                Our Legacy & Mission
            </span>
            <h1 class="font-heading text-5xl sm:text-7xl lg:text-8xl font-black text-white leading-tight mb-6 tracking-tight scroll-reveal opacity-0 translate-y-8 delay-100">
                The <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">VISION</span> Way.
            </h1>
            <p class="text-lg sm:text-xl text-white/60 max-w-2xl font-light leading-relaxed scroll-reveal opacity-0 translate-y-8 delay-200">
                India's top-tier coaching destination for RAILWAY aspirants, where discipline meets strategic excellence.
            </p>
        </div>
    </section>

    <!-- Core Narrative Section -->
    <section class="py-24 bg-brand-bg relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <div class="scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000">
                    <div class="relative group">
                        <!-- Asymmetric Frame -->
                        <div class="absolute -inset-4 border-2 border-brand-orange translate-x-4 translate-y-4 group-hover:translate-x-2 group-hover:translate-y-2 transition-transform duration-500"></div>
                        <div class="relative z-10 bg-white p-2 shadow-solid">
                            <img src="{{ $site_assets['about_study_env_image'] ?? 'https://images.unsplash.com/photo-1524178232363-1fb28f74b0cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80' }}" alt="Study Environment" class="w-full h-[500px] object-cover filter grayscale hover:grayscale-0 transition-all duration-700" />
                        </div>
                    </div>
                </div>

                <div class="scroll-reveal opacity-0 translate-x-12 transition-all duration-1000">
                    <span class="inline-flex items-center gap-2 text-brand-cyan font-bold tracking-widest uppercase text-sm mb-6">
                        <span class="w-8 h-0.5 bg-brand-cyan"></span> Who We Are
                    </span>
                    <h2 class="font-heading text-4xl md:text-5xl font-black text-brand-dark leading-tight mb-8">
                        The Most <span class="underline-gradient">Reliable Support</span> for Your Railway Journey.
                    </h2>
                    
                    <div class="space-y-6 text-brand-dark/70 text-lg font-medium leading-relaxed">
                        <p class="border-l-4 border-brand-orange pl-6 py-2 bg-white/50 italic">
                            "Studying for a tough exam like IAS is not an easy feat. Therefore, the best way to get yourself prepared is to seek proper guidance from genuine career counselors."
                        </p>
                        <p>
                            The Vision Classes is one of the most reliable and worthy support institutes to crack Railway exams. It is India’s top coaching institute that delivers high-quality and result-oriented IAS classes for the aspirants preparing for the Railway exam.
                        </p>
                        <p>
                            Our IAS Study Center provides the Civil Services aspirants with a single-point program to meet all their requirements towards clearing the toughest examination in India.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Deep Dive / Potential Section -->
    <section class="py-24 bg-brand-dark text-white relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                
                <div class="scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000">
                    <h2 class="font-heading text-4xl lg:text-5xl font-black leading-tight mb-8">
                        Catering to <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">Young Minds.</span>
                    </h2>
                    <p class="text-white/60 text-lg leading-relaxed mb-8 font-light">
                        The Vision Classes has been instrumental in catering to the needs of the young minds through its best education support system. It offers an integrated course to aspirants that focuses on individual needs and helps them to explore the potential within them.
                    </p>
                    <p class="text-white/60 text-lg leading-relaxed mb-10 font-light">
                        We are working to bridge the gap between aspirants and their career goals with the right implementation of the updated study material and guidance given by the expert faculty. We are helping students in online and offline mode by providing live classes, text-based learning modules, practice tests, quizzes, and many more.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-white/5 border border-white/10 p-6 rounded-sm shadow-solid-colored">
                            <h4 class="font-bold text-xl mb-2 text-brand-orange">Hybrid Learning</h4>
                            <p class="text-white/40 text-sm">Online & Offline modes for maximum flexibility.</p>
                        </div>
                        <div class="bg-white/5 border border-white/10 p-6 rounded-sm shadow-solid-colored">
                            <h4 class="font-bold text-xl mb-2 text-brand-cyan">Expert Faculty</h4>
                            <p class="text-white/40 text-sm">Guidance from veterans in the field of Civil Services.</p>
                        </div>
                    </div>
                </div>

                <div class="relative scroll-reveal opacity-0 translate-x-12 transition-all duration-1000">
                    <div class="absolute -inset-4 border-2 border-brand-cyan -translate-x-4 -translate-y-4"></div>
                    <div class="relative z-10 bg-white/10 border border-white/20 p-2">
                        <img src="{{ $site_assets['about_learning_feature_image'] ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80' }}" alt="Learning" class="w-full h-[500px] object-cover" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision Section (Brutalist Style) -->
    <section class="py-24 bg-brand-bg relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white border-4 border-brand-dark p-12 lg:p-20 shadow-solid relative overflow-hidden scroll-reveal opacity-0 translate-y-12 transition-all duration-1000">
                <!-- Decorative background text -->
                <div class="absolute -top-10 -right-10 font-heading text-[15rem] font-black text-brand-dark/5 pointer-events-none select-none uppercase">Vision</div>
                
                <div class="relative z-10">
                    <span class="inline-block mb-6 px-4 py-1.5 bg-brand-dark text-white font-bold text-xs tracking-widest uppercase rounded-sm">
                        Our Vision & Purpose
                    </span>
                    <h2 class="font-heading text-4xl lg:text-6xl font-black text-brand-dark mb-10 leading-tight max-w-4xl">
                        To build a <span class="text-brand-orange">Great IAS coaching institute</span> in Delhi that stands ahead.
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 text-brand-dark/70 text-lg leading-relaxed">
                        <p>
                            At The Vision Classes, our vision is to build a great IAS coaching institute in Delhi that can stand ahead of other available coaching centers of the nation. Our experts believe that given exposure and opportunity, every student has it within them to succeed as an individual and also as a professional with their values intact.
                        </p>
                        <p>
                            We understand that students need guidance to achieve success in their life, and therefore, we have created several specific programs to help them out. Every student has potential; we just provide the right spark and environment to ignite it.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section (Final Text Integration) -->
    <section class="py-24 bg-white border-t border-brand-dark/10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 scroll-reveal opacity-0 translate-y-8 transition-all duration-700">
                <p class="uppercase tracking-widest text-sm font-bold text-brand-cyan mb-4">The Differentiator</p>
                <h2 class="font-heading text-4xl lg:text-5xl font-black text-brand-dark">
                    Why The Vision Classes <span class="underline-gradient">Stands Ahead</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Reason 1 -->
                <div class="bg-brand-bg border border-brand-dark/10 p-8 shadow-solid hover:-translate-y-2 transition-all duration-500 scroll-reveal opacity-0 translate-y-8">
                    <div class="w-12 h-12 bg-brand-dark text-white flex items-center justify-center font-black text-xl mb-6 rounded-sm">01</div>
                    <h4 class="font-bold text-xl mb-4 text-brand-dark">Proven Track Record</h4>
                    <p class="text-brand-dark/60 text-sm leading-relaxed">Approaching an institute that has helped many students succeed in their goals is vital. We take pride in our history of excellence.</p>
                </div>

                <!-- Reason 2 -->
                <div class="bg-brand-orange border border-brand-dark/10 p-8 shadow-solid hover:-translate-y-2 transition-all duration-500 scroll-reveal opacity-0 translate-y-8 delay-100">
                    <div class="w-12 h-12 bg-white text-brand-orange flex items-center justify-center font-black text-xl mb-6 rounded-sm">02</div>
                    <h4 class="font-bold text-xl mb-4 text-brand-dark">Individual Focus</h4>
                    <p class="text-brand-dark/80 text-sm leading-relaxed">Our integrated course focuses on individual needs, helping students explore and master the potential within them.</p>
                </div>

                <!-- Reason 3 -->
                <div class="bg-brand-cyan border border-brand-dark/10 p-8 shadow-solid hover:-translate-y-2 transition-all duration-500 scroll-reveal opacity-0 translate-y-8 delay-200 text-white">
                    <div class="w-12 h-12 bg-white text-brand-cyan flex items-center justify-center font-black text-xl mb-6 rounded-sm">03</div>
                    <h4 class="font-bold text-xl mb-4 text-white">Single-Point Program</h4>
                    <p class="text-white/80 text-sm leading-relaxed">A complete ecosystem that meets all requirements for clearing the toughest examination in India under one roof.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-20 bg-brand-dark overflow-hidden relative">
        <!-- Floating shapes -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-brand-orange rounded-full filter blur-[100px] opacity-10"></div>
        <div class="absolute bottom-0 right-0 w-64 h-64 bg-brand-cyan rounded-full filter blur-[100px] opacity-10"></div>
        
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10 scroll-reveal opacity-0 translate-y-8 transition-all duration-1000">
            <h2 class="font-heading text-4xl md:text-5xl font-black text-white mb-10 leading-tight">
                Ready to explore your <span class="text-brand-orange">full potential?</span>
            </h2>
            <div class="flex flex-wrap justify-center gap-6">
                <a href="{{ route('enroll') }}" class="px-10 py-5 bg-brand-orange text-white font-bold uppercase tracking-widest text-sm shadow-solid-colored hover:-translate-y-1 transition-all">
                    Enroll Now
                </a>
                <a href="{{ route('contact') }}" class="px-10 py-5 bg-transparent border-2 border-white text-white font-bold uppercase tracking-widest text-sm hover:bg-white hover:text-brand-dark transition-all">
                    Contact Us
                </a>
            </div>
        </div>
    </section>
@endsection
