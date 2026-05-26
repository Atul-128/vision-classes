@extends('frontend.layouts.base')

@section('page-content')
    <!-- Hero Section (Modern Slider) -->
    <section class="relative w-full h-[95vh] min-h-[600px] overflow-hidden bg-brand-dark">
        <div id="bannerSlider" class="w-full h-full relative">
            
            <!-- Slide 1 -->
            <div class="banner-slide absolute inset-0 w-full h-full transition-opacity duration-1000 opacity-100 z-20">
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                     class="absolute inset-0 w-full h-full object-cover" alt="Banner 1" />
                <div class="absolute inset-0 bg-gradient-to-r from-brand-dark via-brand-dark/80 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-brand-orange/40 to-transparent mix-blend-multiply"></div>
                
                <div class="relative z-20 h-full max-w-7xl mx-auto px-6 flex flex-col justify-center">
                    <div class="max-w-3xl pt-20">
                        <span class="inline-block mb-6 px-4 py-1.5 bg-brand-orange text-white font-bold text-xs tracking-widest uppercase rounded-sm">
                            RAILWAY Coaching Institute
                        </span>
                        <h1 class="font-heading text-5xl sm:text-7xl lg:text-8xl font-black text-white leading-[1] mb-6 tracking-tight">
                            Command your <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">future.</span>
                        </h1>
                        <p class="text-lg sm:text-xl text-white/80 mb-10 max-w-xl font-light leading-relaxed border-l-2 border-brand-orange pl-4">
                            Build your concepts foundation with trusted experts. We forge ambitious aspirants into top-ranking officers.
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('course') }}" class="px-8 py-4 bg-white text-brand-dark font-bold uppercase tracking-wider text-sm border-2 border-white shadow-solid hover:bg-transparent hover:text-white transition-all">
                                Explore Programs
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="banner-slide absolute inset-0 w-full h-full transition-opacity duration-1000 opacity-0 z-10">
                <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                     class="absolute inset-0 w-full h-full object-cover filter grayscale" alt="Banner 2" />
                <div class="absolute inset-0 bg-gradient-to-l from-brand-dark via-brand-dark/90 to-brand-dark/40"></div>
                
                <div class="relative z-20 h-full max-w-7xl mx-auto px-6 flex flex-col justify-center items-end text-right">
                    <div class="max-w-3xl pt-20">
                        <span class="inline-block mb-6 px-4 py-1.5 bg-brand-cyan text-white font-bold text-xs tracking-widest uppercase rounded-sm">
                            Foundation & Advanced
                        </span>
                        <h1 class="font-heading text-5xl sm:text-7xl lg:text-8xl font-black text-white leading-[1] mb-6 tracking-tight">
                            Master <span class="text-transparent bg-clip-text bg-gradient-to-l from-brand-orange to-brand-cyan">Math</span> <br/> Optional.
                        </h1>
                        <p class="text-lg sm:text-xl text-white/80 mb-10 max-w-xl ml-auto font-light leading-relaxed border-r-2 border-brand-cyan pr-4">
                            Unlock high-scoring potential with our specialized GD strategy designed for ultimate precision.
                        </p>
                        <a href="{{ route('course') }}" class="px-8 py-4 bg-gradient-to-r from-brand-orange to-brand-cyan text-white font-bold uppercase tracking-wider text-sm shadow-solid transition-all inline-block">
                            Join Math Batch
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slider Controls -->
        <div class="absolute bottom-10 left-6 lg:left-auto lg:right-10 z-30 flex gap-4">
            <button onclick="prevSlide()" class="w-12 h-12 flex items-center justify-center bg-white/10 backdrop-blur-md border border-white/20 text-white hover:bg-brand-orange hover:border-brand-orange transition-colors rounded-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <button onclick="nextSlide()" class="w-12 h-12 flex items-center justify-center bg-white/10 backdrop-blur-md border border-white/20 text-white hover:bg-brand-orange hover:border-brand-orange transition-colors rounded-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </section>

    <!-- Criss-Cross Marquee Section -->
   <section class="py-20 relative overflow-hidden bg-brand-bg flex flex-col justify-center items-center h-[400px] animate-[zoomBg_10s_ease-in-out_infinite]">

    <!-- Glow Background -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-[-100px] left-[10%] w-[300px] h-[300px] bg-brand-orange/20 blur-[120px] rounded-full"></div>

        <div class="absolute bottom-[-120px] right-[10%] w-[350px] h-[350px] bg-white/10 blur-[140px] rounded-full"></div>

        <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(255,255,255,0.03)_1px,transparent_1px),linear-gradient(to_bottom,rgba(255,255,255,0.03)_1px,transparent_1px)] bg-[size:40px_40px]"></div>
    </div>

    <!-- Noise Texture -->
    <div class="absolute inset-0 opacity-[0.04] mix-blend-overlay pointer-events-none"
        style="background-image:url('https://www.transparenttextures.com/patterns/asfalt-dark.png')">
    </div>

    <!-- Floating Particles -->
    <div class="absolute inset-0 pointer-events-none">
        <span class="absolute top-[20%] left-[15%] w-2 h-2 bg-white rounded-full animate-ping"></span>

        <span class="absolute top-[60%] left-[70%] w-3 h-3 bg-brand-orange rounded-full animate-pulse"></span>

        <span class="absolute top-[40%] left-[50%] w-2 h-2 bg-white/70 rounded-full animate-bounce"></span>
    </div>

    <!-- Center Content -->
    <!-- <div class="relative z-30 text-center mb-6">
        <h2 class="text-5xl font-extrabold text-white tracking-wide uppercase">
            VISION CLASSES
        </h2>

        <p class="text-brand-orange text-xl font-semibold tracking-[5px] mt-2">
            INDIA'S PREMIER COACHING INSTITUTE
        </p> -->
    </div>

    <div class="absolute w-full h-full flex items-center justify-center top-0 pointer-events-none">

        <!-- Band 1 -->
        <div class="absolute w-[120%] h-[70px] bg-brand-dark/80 backdrop-blur-md border border-white/10 transform -rotate-[3deg] flex items-center overflow-hidden z-20 shadow-2xl">

            <div class="flex whitespace-nowrap animate-marquee-left hover:[animation-play-state:paused] font-heading font-bold text-xl text-white tracking-widest uppercase drop-shadow-[0_2px_8px_rgba(0,0,0,0.5)]">

                <span class="mx-8 flex items-center gap-3">GDS</span>

                <span class="mx-8 flex items-center gap-3">
                    <span class="text-brand-orange text-2xl">✦</span>
                </span>

                <span class="mx-8 flex items-center gap-3">Railway</span>

                <span class="mx-8 flex items-center gap-3">
                    <span class="text-brand-orange text-2xl">✦</span>
                </span>

                <span class="mx-8 flex items-center gap-3">CGL</span>

                <span class="mx-8 flex items-center gap-3">
                    <span class="text-brand-orange text-2xl">✦</span>
                </span>

                <span class="mx-8 flex items-center gap-3">CHSL</span>

                <span class="mx-8 flex items-center gap-3">
                    <span class="text-brand-orange text-2xl">✦</span>
                </span>
            </div>

            <div class="flex whitespace-nowrap animate-marquee-left hover:[animation-play-state:paused] font-heading font-bold text-xl text-white tracking-widest uppercase drop-shadow-[0_2px_8px_rgba(0,0,0,0.5)]"
                aria-hidden="true">

                <span class="mx-8 flex items-center gap-3">GDS</span>

                <span class="mx-8 flex items-center gap-3">
                    <span class="text-brand-orange text-2xl">✦</span>
                </span>

                <span class="mx-8 flex items-center gap-3">Railway</span>

                <span class="mx-8 flex items-center gap-3">
                    <span class="text-brand-orange text-2xl">✦</span>
                </span>

                <span class="mx-8 flex items-center gap-3">CGL</span>

                <span class="mx-8 flex items-center gap-3">
                    <span class="text-brand-orange text-2xl">✦</span>
                </span>
            </div>
        </div>

        <!-- Band 2 -->
        <div class="absolute w-[120%] h-[70px] bg-brand-orange/90 backdrop-blur-md border-y border-white/20 transform rotate-[3deg] flex items-center overflow-hidden z-10 shadow-2xl">

            <div class="flex whitespace-nowrap animate-marquee-right hover:[animation-play-state:paused] font-heading font-extrabold text-xl text-brand-dark tracking-widest uppercase drop-shadow-[0_2px_8px_rgba(0,0,0,0.2)]">
<!-- 
                <span class="mx-8 flex items-center gap-3">AIR 1 SELECTION</span> -->

                <span class="mx-8 flex items-center gap-3">—</span>

                <span class="mx-8 flex items-center gap-3">TOP 100 RANKERS</span>

                <span class="mx-8 flex items-center gap-3">—</span>

                <span class="mx-8 flex items-center gap-3">500+ SUCCESS STORIES</span>

                <span class="mx-8 flex items-center gap-3">—</span>

                <span class="mx-8 flex items-center gap-3">HIGH SCORING</span>

                <span class="mx-8 flex items-center gap-3">—</span>
            </div>

            <div class="flex whitespace-nowrap animate-marquee-right hover:[animation-play-state:paused] font-heading font-extrabold text-xl text-brand-dark tracking-widest uppercase drop-shadow-[0_2px_8px_rgba(0,0,0,0.2)]"
                aria-hidden="true">

                <!-- <span class="mx-8 flex items-center gap-3">AIR 1 SELECTION</span> -->

                <span class="mx-8 flex items-center gap-3">—</span>

                <span class="mx-8 flex items-center gap-3">TOP 100 RANKERS</span>

                <span class="mx-8 flex items-center gap-3">—</span>

                <span class="mx-8 flex items-center gap-3">500+ SUCCESS STORIES</span>

                <span class="mx-8 flex items-center gap-3">—</span>

                <span class="mx-8 flex items-center gap-3">HIGH SCORING</span>

                <span class="mx-8 flex items-center gap-3">—</span>
            </div>
        </div>
    </div>
</section>

<style>
    @keyframes zoomBg {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.02);
        }
    }

    @keyframes marquee-left {
        0% {
            transform: translateX(0%);
        }

        100% {
            transform: translateX(-100%);
        }
    }

    @keyframes marquee-right {
        0% {
            transform: translateX(-100%);
        }

        100% {
            transform: translateX(0%);
        }
    }

    .animate-marquee-left {
        animation: marquee-left 20s linear infinite;
    }

    .animate-marquee-right {
        animation: marquee-right 20s linear infinite;
    }
</style>

    <!-- Premium Courses Section -->
    <section id="courses" class="py-24 bg-brand-bg relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8 scroll-reveal opacity-0 translate-y-8 transition-all duration-700">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-2 text-brand-cyan font-bold tracking-widest uppercase text-sm mb-4">
                        <span class="w-8 h-0.5 bg-brand-cyan"></span> Explore Programs
                    </span>
                    <h2 class="font-heading text-4xl md:text-5xl lg:text-6xl font-black text-brand-dark leading-tight">
                        Our <span class="underline-gradient">Premium Courses</span>
                    </h2>
                </div>
                <p class="text-brand-dark/70 text-lg max-w-md font-medium border-l-2 border-brand-orange pl-4">
                    Empower your preparation with a meticulously designed curriculum, expert faculty, and a proven track record.
                </p>
            </div>

            <div id="course-scroll-container" class="flex overflow-x-auto gap-8 pb-12 custom-scrollbar relative snap-x snap-mandatory">
                @foreach($courses as $course)
                <div class="flex-none w-[280px] sm:w-[320px] bg-white border border-black/10 group cursor-pointer scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-{{ ($loop->index + 1) * 100 }} flex flex-col h-full shadow-[0px_0px_0px_0px_#ff5e00] hover:shadow-[8px_8px_0px_0px_#ff5e00] hover:-translate-y-2 snap-center">
                    <div class="relative h-48 w-full overflow-hidden">
                        <img src="{{ asset('uploads/courses/'.$course->image) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 filter grayscale group-hover:grayscale-0" alt="{{ $course->title }}">
                        @if($course->badge)
                        <div class="absolute top-4 left-4 bg-brand-dark text-white text-[10px] font-bold px-2 py-1 uppercase tracking-wider">{{ $course->badge }}</div>
                        @endif
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <h3 class="font-heading text-xl font-bold text-brand-dark mb-3 leading-tight">{{ $course->title }}</h3>
                        <p class="text-brand-dark/60 text-xs mb-6 flex-grow leading-relaxed">{{ $course->description }}</p>
                        
                        <div class="flex gap-3 mb-6">
                            <div class="bg-brand-bg px-2 py-1 text-[10px] font-bold text-brand-dark border border-black/5 uppercase tracking-wide">{{ $course->duration }}</div>
                            <div class="bg-brand-bg px-2 py-1 text-[10px] font-bold text-brand-dark border border-black/5 uppercase tracking-wide">{{ strtoupper($course->mode) }}</div>
                        </div>
                        
                        <div class="flex justify-between items-center pt-4 border-t border-black/10 mt-auto">
                            <span class="font-heading font-black text-xl text-brand-cyan">₹{{ number_format($course->price) }}</span>
                            <a href="{{ route('course') }}" class="w-8 h-8 bg-brand-dark text-white flex items-center justify-center rounded-full group-hover:bg-brand-orange transition-colors">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        // Horizontal Auto-scroll animation for the courses
        document.addEventListener('DOMContentLoaded', function() {
            const courseContainer = document.getElementById('course-scroll-container');
            let isCourseHovered = false;
            let courseScrollSpeed = 0.5; // pixels per frame
            let courseAccumulatedScroll = 0;
            
            if (!courseContainer) return;

            courseContainer.addEventListener('mouseenter', () => isCourseHovered = true);
            courseContainer.addEventListener('mouseleave', () => isCourseHovered = false);
            courseContainer.addEventListener('touchstart', () => isCourseHovered = true);
            courseContainer.addEventListener('touchend', () => {
                setTimeout(() => { isCourseHovered = false; }, 2000);
            });

            function autoScrollCourses() {
                if (!isCourseHovered && courseContainer.scrollWidth > courseContainer.clientWidth) {
                    courseAccumulatedScroll += courseScrollSpeed;
                    
                    if (courseAccumulatedScroll >= 1) {
                        courseContainer.scrollLeft += Math.floor(courseAccumulatedScroll);
                        courseAccumulatedScroll -= Math.floor(courseAccumulatedScroll);
                        
                        // Reset to start if reached end
                        if (Math.ceil(courseContainer.scrollLeft) >= (courseContainer.scrollWidth - courseContainer.clientWidth)) {
                            setTimeout(() => {
                                if (!isCourseHovered) {
                                    courseContainer.scrollTo({ left: 0, behavior: 'smooth' });
                                }
                            }, 1000);
                        }
                    }
                }
                requestAnimationFrame(autoScrollCourses);
            }
            
            setTimeout(() => requestAnimationFrame(autoScrollCourses), 2000);
        });
    </script>

    <!-- Upcoming Batches & Live Ticker Section -->
    <section class="py-24 bg-white border-y-4 border-brand-dark overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            
            <!-- Live Ticket / Ticker -->
            <div class="mb-16 bg-brand-dark p-1 flex items-center shadow-solid-colored scroll-reveal opacity-0 translate-y-4 transition-all duration-700">
                <div class="bg-brand-cyan px-6 py-2 text-white font-black uppercase text-xs tracking-widest animate-pulse shrink-0">Live</div>
                <div class="flex-grow overflow-hidden relative">
                    <div class="flex whitespace-nowrap animate-marquee-left text-white/90 font-bold uppercase text-[10px] tracking-[0.2em] py-2">
                        @foreach($tickers as $ticker)
                        <span class="mx-12">{{ $ticker->message }} •</span>
                        @endforeach
                        @if($tickers->isEmpty())
                        <span class="mx-12">New Admissions Open for 2026-27 Session • Scholarship Test this Sunday • Limited Seats available •</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Header -->
            <div class="text-center mb-12 scroll-reveal opacity-0 translate-y-8 transition-all duration-700">
                <div class="flex items-center justify-center gap-4 mb-4">
                    <div class="w-1 h-12 bg-brand-cyan rounded-full"></div>
                    <h2 class="font-heading text-3xl md:text-5xl font-black text-brand-dark uppercase tracking-tight">
                        {{ $batch_settings['batch_main_title'] ?? 'Upcoming Batches' }} <br/> <span class="text-brand-orange text-lg md:text-2xl">{{ $batch_settings['batch_sub_title'] ?? '' }}</span>
                    </h2>
                </div>
                <p class="text-brand-cyan font-black text-sm uppercase tracking-widest mb-10">{{ $batch_settings['batch_description'] ?? '' }}</p>
                
                <!-- Category Tabs -->
                <div class="flex flex-wrap justify-center gap-3" id="batch-tabs">
                    @php
                        $categories = $batches->pluck('category')->unique();
                        $first_cat = $categories->first();
                    @endphp
                    @foreach($categories as $category)
                    <button onclick="filterBatches('{{ $category }}')" class="batch-tab-btn px-8 py-3 {{ $loop->first ? 'bg-brand-dark text-white' : 'bg-white text-brand-dark border-2 border-brand-dark' }} font-black uppercase text-[10px] tracking-widest shadow-solid hover:bg-brand-orange hover:text-white transition-all" data-category="{{ $category }}">
                        {{ $category }}
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Batch Table (Neo-Brutalist Style) -->
            <div class="overflow-hidden border-4 border-brand-dark shadow-solid scroll-reveal opacity-0 translate-y-12 transition-all duration-700">
                <div id="table-scroll-container" class="max-h-[400px] overflow-y-auto overflow-x-auto custom-scrollbar relative">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead class="sticky top-0 z-20">
                            <tr class="bg-brand-dark text-white border-b-4 border-brand-dark shadow-md">
                                <th class="px-8 py-6 font-black uppercase tracking-widest text-xs whitespace-nowrap">Venue</th>
                                <th class="px-8 py-6 font-black uppercase tracking-widest text-xs whitespace-nowrap">Time</th>
                                <th class="px-8 py-6 font-black uppercase tracking-widest text-xs whitespace-nowrap">Date</th>
                                <th class="px-8 py-6 font-black uppercase tracking-widest text-xs whitespace-nowrap">Fee (One Time)</th>
                                <th class="px-8 py-6 font-black uppercase tracking-widest text-xs text-center whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-brand-dark/10 font-bold text-brand-dark/70 bg-white" id="batch-table-body">
                            @forelse($batches as $batch)
                            <tr class="batch-row hover:bg-brand-bg transition-colors {{ $batch->category == $first_cat ? '' : 'hidden' }}" data-category="{{ $batch->category }}">
                                <td class="px-8 py-6">{{ $batch->venue }}</td>
                                <td class="px-8 py-6">{{ $batch->time }}</td>
                                <td class="px-8 py-6 text-brand-dark font-black">{{ $batch->date }}</td>
                                <td class="px-8 py-6">{{ $batch->fee }}</td>
                                <td class="px-8 py-6 text-center">
                                    <a href="{{ route('enroll') }}" class="inline-block px-6 py-2 bg-brand-dark text-white text-[10px] font-black uppercase tracking-widest shadow-solid-colored hover:translate-x-1 hover:translate-y-1 hover:shadow-none transition-all whitespace-nowrap">Enroll Now</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center uppercase tracking-widest text-xs font-black text-slate-300">No active batches available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Custom scrollbar for neo-brutalist style */
        .custom-scrollbar::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-left: 2px solid #1a1a1a;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #ff5e00;
            border: 2px solid #1a1a1a;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #e62020;
        }
    </style>

    <script>
        function filterBatches(category) {
            // Update buttons
            const btns = document.querySelectorAll('.batch-tab-btn');
            btns.forEach(btn => {
                if(btn.getAttribute('data-category') === category) {
                    btn.classList.remove('bg-white', 'text-brand-dark', 'border-2', 'border-brand-dark');
                    btn.classList.add('bg-brand-dark', 'text-white');
                } else {
                    btn.classList.add('bg-white', 'text-brand-dark', 'border-2', 'border-brand-dark');
                    btn.classList.remove('bg-brand-dark', 'text-white');
                }
            });

            // Update rows
            const rows = document.querySelectorAll('.batch-row');
            rows.forEach(row => {
                if(row.getAttribute('data-category') === category) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
            
            // Reset scroll position when tab changes
            const container = document.getElementById('table-scroll-container');
            if (container) {
                container.scrollTop = 0;
            }
        }

        // Auto-scroll animation for the table
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('table-scroll-container');
            let isHovered = false;
            let scrollSpeed = 0.5; // pixels per frame
            let accumulatedScroll = 0;
            
            if (!container) return;

            container.addEventListener('mouseenter', () => isHovered = true);
            container.addEventListener('mouseleave', () => isHovered = false);
            // Also pause when user manually scrolls
            container.addEventListener('touchstart', () => isHovered = true);
            container.addEventListener('touchend', () => {
                setTimeout(() => { isHovered = false; }, 2000); // Resume after 2s
            });

            function autoScroll() {
                if (!isHovered && container.scrollHeight > container.clientHeight) {
                    // Check if there are multiple rows visible (no need to scroll if only 1-2 rows)
                    const visibleRows = container.querySelectorAll('.batch-row:not(.hidden)');
                    
                    // Only scroll if content is genuinely taller than container
                    if (visibleRows.length > 2) {
                        accumulatedScroll += scrollSpeed;
                        
                        if (accumulatedScroll >= 1) {
                            container.scrollTop += Math.floor(accumulatedScroll);
                            accumulatedScroll -= Math.floor(accumulatedScroll);
                            
                            // Reset to top if reached bottom
                            if (Math.ceil(container.scrollTop) >= (container.scrollHeight - container.clientHeight)) {
                                setTimeout(() => {
                                    if (!isHovered) {
                                        container.scrollTo({ top: 0, behavior: 'smooth' });
                                    }
                                }, 1000);
                            }
                        }
                    }
                }
                requestAnimationFrame(autoScroll);
            }
            
            // Start auto-scroll after a short delay
            setTimeout(() => requestAnimationFrame(autoScroll), 3000);
        });
    </script>

  

    <!-- GD Deep Dive Section -->
    <section class="py-24 bg-brand-dark text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-brand-cyan rounded-full mix-blend-screen filter blur-[120px] opacity-20"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-brand-orange rounded-full mix-blend-screen filter blur-[120px] opacity-20"></div>

        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center relative z-10">
            
            <div class="relative scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000">
                <!-- Asymmetric offset border frame -->
                <div class="absolute inset-0 border-2 border-brand-orange translate-x-4 translate-y-4"></div>
                <div class="relative z-10 bg-white/5 border border-white/10 p-2">
                    <img src="{{ $site_assets['home_math_strategy_image'] ?? 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" alt="Advanced Study" class="w-full h-[500px] object-cover filter grayscale hover:grayscale-0 transition-all duration-700" />
                </div>
            </div>

            <div class="scroll-reveal opacity-0 translate-x-12 transition-all duration-1000">
                <p class="uppercase tracking-widest text-sm font-bold text-brand-orange mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-brand-orange rounded-full"></span> Flagship Program
                </p>
                <h2 class="font-heading text-4xl lg:text-5xl font-black leading-tight mb-8">
                    GD <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">Optional Strategy</span>
                </h2>
                <p class="text-white/60 text-lg leading-relaxed mb-10 font-light border-l border-white/20 pl-4">
                    GD stands out as a highly scoring and structured subject for aspirants with analytical thinking. Unlike subjective subjects, it offers precise answers and consistent scoring opportunities.
                </p>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div class="bg-white/5 p-6 border border-white/10 hover:border-brand-orange transition-colors">
                        <div class="w-10 h-10 bg-brand-orange text-brand-dark flex items-center justify-center font-black text-lg mb-4 rounded-sm">01</div>
                        <h4 class="font-bold text-xl mb-2">High Scoring Potential</h4>
                        <p class="text-white/50 text-sm leading-relaxed">Objective evaluation ensures fair and maximum marking, giving you a definitive edge.</p>
                    </div>
                    <div class="bg-white/5 p-6 border border-white/10 hover:border-brand-cyan transition-colors">
                        <div class="w-10 h-10 bg-brand-cyan text-white flex items-center justify-center font-black text-lg mb-4 rounded-sm">02</div>
                        <h4 class="font-bold text-xl mb-2">Predictable Syllabus</h4>
                        <p class="text-white/50 text-sm leading-relaxed">No frequent changes, allowing for structured, long-term planning and complete mastery.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Expert Faculty Section -->
    <section class="relative min-h-[600px] flex flex-col lg:flex-row overflow-hidden border-y-4 border-brand-dark">
        <!-- Left Side: Content (Orange) -->
        <div class="lg:w-[40%] bg-brand-orange p-12 lg:p-20 flex flex-col justify-center scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000">
            <span class="text-brand-dark font-black tracking-[0.3em] uppercase text-[10px] mb-4 block">Our Team</span>
            <h2 class="font-heading text-4xl lg:text-6xl font-black text-white leading-tight mb-8 uppercase tracking-tighter">
                Meet Our <br/> <span class="text-brand-dark">Expert Faculty</span>
            </h2>
            <p class="text-brand-dark font-medium leading-relaxed max-w-md border-l-4 border-brand-dark pl-6">
                The power of knowledge and the aptitude to utilize it, is the core of a Civil services exam preparation. As we strive to provide our students just that, we are humbly proud of our excellent faculties, who deliver their best and help you achieve what you truly deserve.
            </p>
        </div>

        <!-- Right Side: Faculty Grid (Navy) -->
        <div class="lg:w-[60%] bg-brand-dark p-12 lg:p-20 flex items-center scroll-reveal opacity-0 translate-x-12 transition-all duration-1000">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full">
                @forelse($faculties as $faculty)
                <div class="group scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-{{ $loop->index * 100 }}">
                    <div class="relative aspect-square border-4 border-brand-dark shadow-solid-colored mb-6 overflow-hidden bg-brand-bg">
                        <img src="{{ asset('uploads/faculty/'.$faculty->image) }}" class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="{{ $faculty->name }}">
                        <div class="absolute inset-0 bg-brand-orange/10 mix-blend-multiply opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <h3 class="font-heading font-black text-xl text-white mb-1 uppercase tracking-tight">{{ $faculty->name }}</h3>
                    <p class="text-brand-orange text-[10px] font-black uppercase tracking-widest">{{ $faculty->designation }}</p>
                </div>
                @empty
                <!-- Faculty 1 -->
                <div class="group scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-100">
                    <div class="relative aspect-square border-4 border-brand-dark shadow-solid-colored mb-6 overflow-hidden bg-brand-bg">
                        <img src="{{ asset('images/pic20 (1).png') }}  " class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="M. Maheep Sir">
                        <div class="absolute inset-0 bg-brand-orange/10 mix-blend-multiply opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <h3 class="font-heading font-black text-xl text-white mb-1 uppercase tracking-tight">M. Maheep Sir</h3>
                    <p class="text-brand-orange text-[10px] font-black uppercase tracking-widest">Founder Faculty, GD</p>
                </div>

                <!-- Faculty 2 -->
                <div class="group scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-200">
                    <div class="relative aspect-square border-4 border-brand-dark shadow-solid-colored mb-6 overflow-hidden bg-brand-bg">
                        <img src="{{ asset('images/pic20 (2).jpg') }}  " class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="Jahedu Hussan">
                        <div class="absolute inset-0 bg-brand-orange/10 mix-blend-multiply opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <h3 class="font-heading font-black text-xl text-white mb-1 uppercase tracking-tight">Jahedu Hussan</h3>
                    <p class="text-brand-orange text-[10px] font-black uppercase tracking-widest">Course Coordinator</p>
                </div>

                <!-- Faculty 3 -->
                <div class="group scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-300">
                    <div class="relative aspect-square border-4 border-brand-dark shadow-solid-colored mb-6 overflow-hidden bg-brand-bg">
                        <img src="{{ asset('images/pic20 (2).png') }}  " class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all duration-500" alt="N. Nirmal">
                        <div class="absolute inset-0 bg-brand-orange/10 mix-blend-multiply opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    </div>
                    <h3 class="font-heading font-black text-xl text-white mb-1 uppercase tracking-tight">N. Nirmal</h3>
                    <p class="text-brand-orange text-[10px] font-black uppercase tracking-widest">Program Coordinator</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Achievers & Stats -->
    <section id="achievers" class="py-24 bg-brand-bg relative">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="text-center max-w-3xl mx-auto mb-20 scroll-reveal opacity-0 translate-y-8 transition-all duration-700">
                <h2 class="font-heading text-4xl lg:text-6xl font-black text-brand-dark tracking-tight mb-6">
                    Meet Our <span class="underline-gradient">Performers</span>
                </h2>
                <p class="text-lg text-brand-dark/70 font-medium">
                    We don't just teach; we shape futures. Witness the dedication and triumph of our students who conquered the toughest competitive exams.
                </p>
            </div>

            <!-- Brutalist Number Counters -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-20 scroll-reveal opacity-0 translate-y-12 transition-all duration-700 delay-100">
                <div class="bg-white border-2 border-brand-dark p-8 text-center shadow-solid">
                    <p class="font-heading text-5xl lg:text-6xl font-black text-brand-cyan mb-2"><span class="counter" data-target="3000">0</span>+</p>
                    <p class="text-brand-dark font-bold uppercase tracking-wider text-xs">Students Mentored</p>
                </div>
                <div class="bg-white border-2 border-brand-dark p-8 text-center shadow-solid">
                    <p class="font-heading text-5xl lg:text-6xl font-black text-brand-orange mb-2"><span class="counter" data-target="120">0</span>+</p>
                    <p class="text-brand-dark font-bold uppercase tracking-wider text-xs">Railway Selections</p>
                </div>
                <div class="bg-white border-2 border-brand-dark p-8 text-center shadow-solid">
                    <p class="font-heading text-5xl lg:text-6xl font-black text-brand-cyan mb-2"><span class="counter" data-target="50">0</span>+</p>
                    <p class="text-brand-dark font-bold uppercase tracking-wider text-xs">Top 100 Rankers</p>
                </div>
                <div class="bg-white border-2 border-brand-dark p-8 text-center shadow-solid">
                    <p class="font-heading text-5xl lg:text-6xl font-black text-brand-orange mb-2"><span class="counter" data-target="85">0</span>%</p>
                    <p class="text-brand-dark font-bold uppercase tracking-wider text-xs">Success Rate</p>
                </div>
            </div>

            <!-- Dynamic Hall of Fame (Scrolling Marquees) -->
            <div class="space-y-12 py-10 overflow-hidden">
                
                @if($performers->count() > 0)
                @php
                    // Split performers into two halves for two rows
                    $half = ceil($performers->count() / 2);
                    $row1 = $performers->take($half);
                    $row2 = $performers->skip($half);
                    
                    // If row2 is empty (only 1 performer), we can just duplicate row1 or handle it
                    if($row2->isEmpty()) {
                        $row2 = $row1;
                    }
                @endphp

                <!-- Row 1: Right to Left -->
                <div class="flex whitespace-nowrap animate-marquee-left hover:[animation-play-state:paused]">
                    @foreach($row1->merge($row1)->merge($row1)->merge($row1) as $performer)
                    <div class="flex-shrink-0 mx-6 group">
                        <div class="w-[240px] bg-white border-2 border-brand-dark shadow-solid transition-all group-hover:-translate-y-2 group-hover:shadow-[8px_8px_0px_0px_#ff5e00] overflow-hidden relative">
                            <!-- Full Card Image -->
                            <div class="relative h-[320px] w-full overflow-hidden">
                                <img src="{{ asset('uploads/performers/'.$performer->image) }}" class="w-full h-full object-contain grayscale group-hover:grayscale-0 transition-all duration-700" alt="{{ $performer->name }}">
                                
                                <!-- Brand Badge -->
                                <div class="absolute top-3 left-3 bg-brand-dark text-white text-[7px] font-black px-2 py-0.5 uppercase tracking-widest z-20">{{ $performer->year }}</div>
                                
                                <!-- Info Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/20 to-transparent opacity-90"></div>
                                <div class="absolute bottom-0 left-0 w-full p-5 z-10 text-left">
                                    <h4 class="font-heading font-black text-white text-sm mb-1 uppercase tracking-tight">{{ $performer->name }}</h4>
                                    <div class="flex items-center justify-between">
                                        <p class="font-heading font-black text-brand-orange text-2xl uppercase tracking-tighter">{{ $performer->rank }}</p>
                                        <div class="w-8 h-8 flex items-center justify-center bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-white text-[10px]">✦</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Row 2: Right to Left (Offset for variety) -->
                <div class="flex whitespace-nowrap animate-marquee-left hover:[animation-play-state:paused] [animation-delay:-20s]">
                    @foreach($row2->merge($row2)->merge($row2)->merge($row2) as $performer)
                    <div class="flex-shrink-0 mx-6 group">
                        <div class="w-[240px] bg-white border-2 border-brand-dark shadow-solid transition-all group-hover:-translate-y-2 group-hover:shadow-[8px_8px_0px_0px_#e62020] overflow-hidden relative">
                            <!-- Full Card Image -->
                            <div class="relative h-[320px] w-full overflow-hidden">
                                <img src="{{ asset('uploads/performers/'.$performer->image) }}" class="w-full h-full object-contain grayscale group-hover:grayscale-0 transition-all duration-700" alt="{{ $performer->name }}">
                                
                                <!-- Brand Badge -->
                                <div class="absolute top-3 left-3 bg-brand-cyan text-white text-[7px] font-black px-2 py-0.5 uppercase tracking-widest z-20">{{ $performer->year }}</div>
                                
                                <!-- Info Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/20 to-transparent opacity-90"></div>
                                <div class="absolute bottom-0 left-0 w-full p-5 z-10 text-left">
                                    <h4 class="font-heading font-black text-white text-sm mb-1 uppercase tracking-tight">{{ $performer->name }}</h4>
                                    <div class="flex items-center justify-between">
                                        <p class="font-heading font-black text-brand-cyan text-2xl uppercase tracking-tighter">{{ $performer->rank }}</p>
                                        <div class="w-8 h-8 flex items-center justify-center bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-white text-[10px]">✦</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <!-- Placeholder / Static fallback if no performers added yet -->
                <div class="text-center py-20 border-2 border-dashed border-brand-dark/20 rounded-3xl">
                    <p class="text-brand-dark/40 font-black uppercase tracking-[0.3em]">Success Records Pending</p>
                </div>
                @endif
            </div>
        </div>
    </section>



      <!-- Student Testimonials Section -->
    <section class="py-24 bg-brand-bg relative overflow-hidden">
        <!-- Abstract Background Shapes -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-brand-orange/5 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-brand-cyan/5 rounded-full translate-x-1/4 translate-y-1/4 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center mb-20 scroll-reveal opacity-0 translate-y-8 transition-all duration-700">
                <span class="text-brand-orange font-black tracking-[0.3em] uppercase text-[10px] mb-4 block">Voices of Success</span>
                <h2 class="font-heading text-4xl lg:text-6xl font-black text-brand-dark tracking-tight uppercase">
                    Testimonials
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                @forelse($testimonials as $testimonial)
                <div class="relative group scroll-reveal opacity-0 translate-y-12 transition-all duration-700 delay-{{ ($loop->index + 1) * 200 }} animate-float">
                    <div class="absolute inset-0 bg-brand-dark translate-x-3 translate-y-3 transition-transform group-hover:translate-x-5 group-hover:translate-y-5"></div>
                    <div class="relative bg-white border-2 border-brand-dark p-10 flex flex-col items-center text-center h-full">
                        <div class="absolute -top-6 left-1/2 -translate-x-1/2 w-12 h-12 bg-brand-orange text-white flex items-center justify-center text-2xl font-black shadow-solid">“</div>
                        
                        <p class="text-brand-dark/70 font-medium italic leading-relaxed mb-8 pt-4">
                            "{{ $testimonial->quote }}"
                        </p>
                        
                        <div class="w-20 h-20 rounded-full border-4 border-brand-orange overflow-hidden mb-6 mt-auto">
                            <img src="{{ asset('uploads/testimonials/'.$testimonial->image) }}" class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all" alt="{{ $testimonial->name }}">
                        </div>
                        
                        <h4 class="font-heading font-black text-brand-dark text-lg uppercase tracking-tight">{{ $testimonial->name }}</h4>
                        <p class="text-brand-orange font-black text-[10px] uppercase tracking-widest mt-1">{{ $testimonial->rank }} {{ $testimonial->year }}</p>
                    </div>
                </div>
                @empty
                <!-- Testimonial 1 -->
                <div class="relative group scroll-reveal opacity-0 translate-y-12 transition-all duration-700 delay-100 animate-float">
                    <div class="absolute inset-0 bg-brand-dark translate-x-3 translate-y-3 transition-transform group-hover:translate-x-5 group-hover:translate-y-5"></div>
                    <div class="relative bg-white border-2 border-brand-dark p-10 flex flex-col items-center text-center">
                        <div class="absolute -top-6 left-1/2 -translate-x-1/2 w-12 h-12 bg-brand-orange text-white flex items-center justify-center text-2xl font-black shadow-solid">“</div>
                        
                        <p class="text-brand-dark/70 font-medium italic leading-relaxed mb-8 pt-4">
                            "Hello everyone. I am Divyanshu Choudhary and I have secured AIR 30 in Railway 2020. I am grateful to Mahitosh Maheep Sir and The Vision Classes team for making me realise my dream."
                        </p>
                        
                        <div class="w-20 h-20 rounded-full border-4 border-brand-orange overflow-hidden mb-6">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop" class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all" alt="Divyanshu Choudhary">
                        </div>
                        
                        <h4 class="font-heading font-black text-brand-dark text-lg uppercase tracking-tight">Divyanshu Choudhary</h4>
                        <p class="text-brand-orange font-black text-[10px] uppercase tracking-widest mt-1">AIR 30 CSE 2020</p>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="relative group scroll-reveal opacity-0 translate-y-12 transition-all duration-700 delay-300 animate-float-delayed">
                    <div class="absolute inset-0 bg-brand-dark translate-x-3 translate-y-3 transition-transform group-hover:translate-x-5 group-hover:translate-y-5"></div>
                    <div class="relative bg-white border-2 border-brand-dark p-10 flex flex-col items-center text-center">
                        <div class="absolute -top-6 left-1/2 -translate-x-1/2 w-12 h-12 bg-brand-cyan text-white flex items-center justify-center text-2xl font-black shadow-solid">“</div>
                        
                        <p class="text-brand-dark/70 font-medium italic leading-relaxed mb-8 pt-4">
                            "My name is Preetam Kumar and I secured AIR-9 this year in Railway-21. Questions in the test series were from diverse areas and new, providing opportunity to think and solve instantly."
                        </p>
                        
                        <div class="w-20 h-20 rounded-full border-4 border-brand-cyan overflow-hidden mb-6">
                            <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=200&h=200&fit=crop" class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all" alt="Preetam Kumar">
                        </div>
                        
                        <h4 class="font-heading font-black text-brand-dark text-lg uppercase tracking-tight">Preetam Kumar</h4>
                        <p class="text-brand-cyan font-black text-[10px] uppercase tracking-widest mt-1">AIR 9 CSE 2021</p>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="relative group scroll-reveal opacity-0 translate-y-12 transition-all duration-700 delay-500 animate-float-extra-delayed">
                    <div class="absolute inset-0 bg-brand-dark translate-x-3 translate-y-3 transition-transform group-hover:translate-x-5 group-hover:translate-y-5"></div>
                    <div class="relative bg-white border-2 border-brand-dark p-10 flex flex-col items-center text-center">
                        <div class="absolute -top-6 left-1/2 -translate-x-1/2 w-12 h-12 bg-brand-dark text-white flex items-center justify-center text-2xl font-black shadow-solid">“</div>
                        
                        <p class="text-brand-dark/70 font-medium italic leading-relaxed mb-8 pt-4">
                            "I had joined The Vision Classes's test series for 2021 GD (Mains). It was really helpful & the surprising questions in paper made me habitual of Railway papers. Sir was really supportive."
                        </p>
                        
                        <div class="w-20 h-20 rounded-full border-4 border-brand-dark overflow-hidden mb-6">
                            <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?w=200&h=200&fit=crop" class="w-full h-full object-cover filter grayscale group-hover:grayscale-0 transition-all" alt="Arpit Gupta">
                        </div>
                        
                        <h4 class="font-heading font-black text-brand-dark text-lg uppercase tracking-tight">Arpit Gupta</h4>
                        <p class="text-brand-dark/40 font-black text-[10px] uppercase tracking-widest mt-1">AIR 54 CSE 2021</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>



    <!-- About / Why Choose Us & Student Life (Bento Grid) -->
    <section id="about" class="py-24 bg-white border-t border-b border-black/10">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="mb-16 scroll-reveal opacity-0 translate-y-8 transition-all duration-700">
                <p class="uppercase tracking-widest text-sm font-bold text-brand-cyan mb-4 flex items-center gap-2">
                    <span class="w-8 h-0.5 bg-brand-cyan"></span> Campus & Life
                </p>
                <h2 class="font-heading text-4xl md:text-5xl font-black text-brand-dark leading-tight">
                    Why Choose <br/> <span class="underline-gradient">The Vision Classes?</span>
                </h2>
            </div>

            <!-- Bento Box Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 auto-rows-[250px]">
                
                <!-- Main Feature (2x2) -->
                <div class="md:col-span-2 md:row-span-2 relative group overflow-hidden bg-brand-dark scroll-reveal opacity-0 translate-y-8 transition-all duration-700">
                    <img src="{{ $site_assets['home_campus_image'] ?? 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80' }}" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-40 group-hover:scale-105 transition-all duration-700 filter grayscale" alt="Campus">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8">
                        <h3 class="font-heading text-3xl font-black text-white mb-3">Holistic Development</h3>
                        <p class="text-white/70 font-light max-w-md">We focus on academics, discipline, and personality development through daily activities, events, and student participation.</p>
                    </div>
                </div>

                <!-- Small Box 1 -->
                <div class="bg-brand-bg border border-black/10 p-6 flex flex-col justify-center shadow-solid scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-100 hover:-translate-y-1">
                    <div class="w-12 h-12 bg-brand-orange text-white flex items-center justify-center text-xl font-bold mb-4 rounded-sm">🏫</div>
                    <h4 class="font-bold text-xl text-brand-dark mb-2">Smart Classes</h4>
                    <p class="text-brand-dark/60 text-sm">Digital & interactive learning environments.</p>
                </div>

                <!-- Image Box 1 -->
                <div class="relative overflow-hidden border border-black/10 scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-200">
                    <img src="{{ $site_assets['home_library_image'] ?? 'https://images.unsplash.com/photo-1577896851231-70ef18881754?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" class="w-full h-full object-cover filter grayscale hover:grayscale-0 transition-all duration-500" alt="Library">
                    <div class="absolute top-4 right-4 bg-white text-brand-dark text-xs font-bold px-2 py-1 uppercase">Library</div>
                </div>

                <!-- Image Box 2 -->
                <div class="relative overflow-hidden border border-black/10 scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-300">
                    <img src="{{ $site_assets['home_peer_study_image'] ?? 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}" class="w-full h-full object-cover filter grayscale hover:grayscale-0 transition-all duration-500" alt="Study Group">
                    <div class="absolute bottom-4 left-4 bg-brand-cyan text-white text-xs font-bold px-2 py-1 uppercase">Peer Study</div>
                </div>

                <!-- Small Box 2 -->
                <div class="bg-brand-cyan text-white p-6 flex flex-col justify-center scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-400 hover:-translate-y-1 shadow-solid">
                    <div class="w-12 h-12 bg-white text-brand-cyan flex items-center justify-center text-xl font-bold mb-4 rounded-sm">🛡️</div>
                    <h4 class="font-bold text-xl mb-2">Discipline & Values</h4>
                    <p class="text-white/80 text-sm font-light">Focus on moral education, ethics, and behavior.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Minimalist FAQ -->
    <section class="py-24 bg-brand-bg relative">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16 scroll-reveal opacity-0 translate-y-8 transition-all duration-700">
                <p class="uppercase tracking-widest text-sm font-bold text-brand-orange mb-4">Have Questions?</p>
                <h2 class="font-heading text-4xl lg:text-5xl font-black text-brand-dark mb-4">
                    Everything you need to know.
                </h2>
            </div>

            <div class="space-y-0 border-t-2 border-brand-dark">
                <!-- FAQ 1 -->
                <div class="border-b-2 border-brand-dark scroll-reveal opacity-0 translate-y-8 transition-all duration-700">
                    <button class="faq-button w-full text-left py-6 flex justify-between items-center focus:outline-none group">
                        <span class="font-heading text-xl md:text-2xl font-bold text-brand-dark group-hover:text-brand-orange transition-colors">
                            How do I enroll in the Railway program?
                        </span>
                        <span class="faq-icon transform transition-transform duration-300 text-brand-orange text-3xl font-light">
                            +
                        </span>
                    </button>
                    <div class="faq-answer">
                        <div class="pb-6 text-brand-dark/70 font-medium leading-relaxed pr-8 border-l-2 border-brand-orange pl-4 ml-2 mb-4">
                            You can enroll by filling out the online admission form available on our website. After submission, our counseling team will contact you to guide you through the process.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="border-b-2 border-brand-dark scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-100">
                    <button class="faq-button w-full text-left py-6 flex justify-between items-center focus:outline-none group">
                        <span class="font-heading text-xl md:text-2xl font-bold text-brand-dark group-hover:text-brand-orange transition-colors">
                            What study materials are provided?
                        </span>
                        <span class="faq-icon transform transition-transform duration-300 text-brand-orange text-3xl font-light">
                            +
                        </span>
                    </button>
                    <div class="faq-answer">
                        <div class="pb-6 text-brand-dark/70 font-medium leading-relaxed pr-8 border-l-2 border-brand-orange pl-4 ml-2 mb-4">
                            We provide comprehensive printed materials, current affairs booklets, daily practice papers, and exclusive access to our online portal.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="border-b-2 border-brand-dark scroll-reveal opacity-0 translate-y-8 transition-all duration-700 delay-200">
                    <button class="faq-button w-full text-left py-6 flex justify-between items-center focus:outline-none group">
                        <span class="font-heading text-xl md:text-2xl font-bold text-brand-dark group-hover:text-brand-orange transition-colors">
                            Are there demo classes available?
                        </span>
                        <span class="faq-icon transform transition-transform duration-300 text-brand-orange text-3xl font-light">
                            +
                        </span>
                    </button>
                    <div class="faq-answer">
                        <div class="pb-6 text-brand-dark/70 font-medium leading-relaxed pr-8 border-l-2 border-brand-orange pl-4 ml-2 mb-4">
                            Yes, we offer up to 3 days of free demo classes for all new batches to let you experience our teaching methodology firsthand.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
