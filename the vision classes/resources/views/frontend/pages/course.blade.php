@extends('frontend.layouts.base')

@section('page-content')
    <!-- Hero Section (Premium Aesthetic) -->
    <section class="relative w-full h-[50vh] min-h-[350px] overflow-hidden bg-brand-dark">
        <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
             class="absolute inset-0 w-full h-full object-cover opacity-30 filter grayscale" alt="Courses Banner" />
        <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/80 to-transparent"></div>
        
        <div class="relative z-10 h-full max-w-7xl mx-auto px-6 flex flex-col justify-center items-center text-center">
            <span class="inline-block mb-4 px-4 py-1.5 bg-brand-cyan text-white font-bold text-xs tracking-widest uppercase rounded-sm scroll-reveal opacity-0 translate-y-4">
                Academic Programs
            </span>
            <h1 class="font-heading text-5xl md:text-7xl font-black text-white leading-tight tracking-tight scroll-reveal opacity-0 translate-y-8 delay-100">
                Explore Our <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">Curriculum.</span>
            </h1>
        </div>
    </section>

    <!-- Category Selection Section -->
    <section class="py-16 bg-brand-bg border-b border-brand-dark/5">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12 scroll-reveal opacity-0 translate-y-8">
                <p class="text-brand-dark/50 font-bold uppercase tracking-widest text-xs mb-2">Select Your Path</p>
                <h2 class="font-heading text-3xl font-black text-brand-dark">Academic Tracks</h2>
            </div>
            
            <div class="flex justify-center">
                <!-- Railway Category Card (Clickable to scroll) -->
                <a href="#course-grid" class="group relative w-full max-w-sm bg-white border-4 border-brand-dark p-10 text-center shadow-solid hover:shadow-solid-colored transition-all duration-500 scroll-reveal opacity-0 translate-y-12">
                    <div class="absolute -top-6 left-1/2 -translate-x-1/2 bg-brand-orange text-white text-[10px] font-black px-4 py-1 uppercase tracking-widest group-hover:scale-110 transition-transform">
                        Flagship
                    </div>
                    <div class="w-20 h-20 bg-brand-dark text-white flex items-center justify-center text-4xl mb-6 mx-auto rounded-full group-hover:bg-brand-orange transition-colors">
                        🏛️
                    </div>
                    <h3 class="font-heading text-3xl font-black text-brand-dark mb-4">RAILWAY</h3>
                    <p class="text-brand-dark/60 text-sm mb-8 leading-relaxed">Complete railway preparation with foundation and advanced modules.</p>
                    <span class="inline-flex items-center gap-2 font-bold text-brand-orange uppercase tracking-wider text-xs">
                        View Courses 
                        <svg class="w-4 h-4 transform group-hover:translate-y-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <!-- Course Grid Section -->
    <section id="course-grid" class="py-24 bg-white scroll-mt-24">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8 scroll-reveal opacity-0 translate-y-8">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-brand-cyan font-bold tracking-widest uppercase text-sm mb-4">
                        <span class="w-8 h-0.5 bg-brand-cyan"></span> Available Batches
                    </span>
                    <h2 class="font-heading text-4xl md:text-5xl font-black text-brand-dark">
                        RAILWAY <span class="underline-gradient">Preparation Modules</span>
                    </h2>
                </div>
                <p class="text-brand-dark/50 text-sm font-bold uppercase tracking-widest">
                    Showing {{ $courses->count() }} Results
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($courses as $course)
                <div class="bg-white border border-brand-dark/10 group cursor-pointer scroll-reveal opacity-0 translate-y-12 transition-all duration-700 flex flex-col h-full shadow-[0px_0px_0px_0px_#110d0a] hover:shadow-[6px_6px_0px_0px_#110d0a] hover:-translate-y-1.5">
                    <div class="relative h-48 w-full overflow-hidden">
                        <img src="{{ Str::startsWith($course->image, ['http://', 'https://']) ? $course->image : asset('uploads/courses/'.$course->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 filter grayscale group-hover:grayscale-0" alt="{{ $course->title }}">
                        <div class="absolute top-3 left-3 bg-brand-dark text-white text-[9px] font-black px-2.5 py-1 uppercase tracking-widest">
                            {{ $course->status ?? 'Active' }}
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="font-heading text-xl font-bold text-brand-dark mb-3 leading-tight group-hover:text-brand-orange transition-colors uppercase tracking-tight">
                            {{ $course->title }}
                        </h3>
                        <p class="text-brand-dark/60 text-xs mb-6 flex-grow leading-relaxed line-clamp-3">
                            {{ $course->description }}
                        </p>
                        
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            <div class="bg-brand-bg px-3 py-1.5 text-[9px] font-black text-brand-dark border border-brand-dark/5 uppercase tracking-wider flex items-center justify-center text-center">
                                {{ $course->duration }}
                            </div>
                            <div class="bg-brand-bg px-3 py-1.5 text-[9px] font-black text-brand-dark border border-brand-dark/5 uppercase tracking-wider flex items-center justify-center text-center">
                                {{ $course->level ?? 'Foundation' }}
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center pt-5 border-t border-brand-dark/5 mt-auto">
                            <div class="flex flex-col">
                                <span class="text-[9px] font-bold text-brand-dark/40 uppercase tracking-widest mb-0.5">Course Fee</span>
                                <span class="font-heading font-black text-xl text-brand-cyan">₹{{ number_format($course->price) }}</span>
                            </div>
                            <a href="{{ route('enroll', $course->id) }}" class="px-5 py-2.5 bg-brand-dark text-white font-bold uppercase tracking-widest text-[10px] hover:bg-brand-orange transition-all shadow-solid hover:shadow-solid-colored">
                                Enroll
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Expert Faculty Section -->
    <section class="relative min-h-[450px] flex flex-col lg:flex-row overflow-hidden border-y-4 border-brand-dark">
        <!-- Left Side: Content (Orange) -->
        <div class="lg:w-[40%] bg-brand-orange p-8 lg:p-16 flex flex-col justify-center scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000">
            <span class="text-brand-dark font-black tracking-[0.3em] uppercase text-[10px] mb-3 block">Our Team</span>
            <h2 class="font-heading text-3xl lg:text-5xl font-black text-white leading-tight mb-6 uppercase tracking-tighter">
                Meet Our <br/> <span class="text-brand-dark">Expert Faculty</span>
            </h2>
            <p class="text-brand-dark font-medium leading-relaxed max-w-md border-l-4 border-brand-dark pl-6">
                The power of knowledge and the aptitude to utilize it, is the core of a Civil services exam preparation. As we strive to provide our students just that, we are humbly proud of our excellent faculties, who deliver their best and help you achieve what you truly deserve.
            </p>
        </div>

        <!-- Right Side: Faculty Grid (Navy) -->
        <div class="lg:w-[60%] bg-brand-dark p-8 lg:p-16 flex items-center scroll-reveal opacity-0 translate-x-12 transition-all duration-1000">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 w-full">
                <!-- Faculty 1 -->
                <div class="group scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-100">
                    <div class="relative aspect-square border-4 border-brand-dark shadow-solid-colored mb-6 overflow-hidden bg-brand-bg">
                        <img src="{{ asset('images/pic20 (1).png') }}" class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="M. Maheep Sir">
                        <div class="absolute inset-0 bg-brand-orange/10 mix-blend-multiply opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <h3 class="font-heading font-black text-xl text-white mb-1 uppercase tracking-tight">M. Maheep Sir</h3>
                    <p class="text-brand-orange text-[10px] font-black uppercase tracking-widest">Founder Faculty, GD</p>
                </div>

                <!-- Faculty 2 -->
                <div class="group scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-200">
                    <div class="relative aspect-square border-4 border-brand-dark shadow-solid-colored mb-6 overflow-hidden bg-brand-bg">
                        <img src="{{ asset('images/pic20 (2).jpg') }}" class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="Jahedu Hussan">
                        <div class="absolute inset-0 bg-brand-orange/10 mix-blend-multiply opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <h3 class="font-heading font-black text-xl text-white mb-1 uppercase tracking-tight">Jahedu Hussan</h3>
                    <p class="text-brand-orange text-[10px] font-black uppercase tracking-widest">Course Coordinator</p>
                </div>

                <!-- Faculty 3 -->
                <div class="group scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-300">
                    <div class="relative aspect-square border-4 border-brand-dark shadow-solid-colored mb-6 overflow-hidden bg-brand-bg">
                        <img src="{{ asset('images/pic20 (2).png') }}" class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="N. Nirmal">
                        <div class="absolute inset-0 bg-brand-orange/10 mix-blend-multiply opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <h3 class="font-heading font-black text-xl text-white mb-1 uppercase tracking-tight">N. Nirmal</h3>
                    <p class="text-brand-orange text-[10px] font-black uppercase tracking-widest">Program Coordinator</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-20 bg-brand-orange relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="max-w-4xl mx-auto px-6 text-center relative z-10">
            <h2 class="font-heading text-4xl font-black text-brand-dark mb-8">
                Not sure which course is <span class="text-white">right for you?</span>
            </h2>
            <a href="{{ route('contact') }}" class="inline-block px-10 py-5 bg-brand-dark text-white font-bold uppercase tracking-widest text-sm shadow-solid hover:-translate-y-1 transition-all">
                Talk to a Mentor
            </a>
        </div>
    </section>
@endsection
