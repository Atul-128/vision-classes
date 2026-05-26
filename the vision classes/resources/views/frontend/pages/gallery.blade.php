@extends('frontend.layouts.base')

@section('page-content')
    <!-- Hero Section (Premium Gallery) -->
    <section class="relative w-full h-[50vh] min-h-[400px] overflow-hidden bg-brand-dark">
        <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
             class="absolute inset-0 w-full h-full object-cover opacity-30 filter grayscale" alt="Gallery Banner" />
        <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/80 to-transparent"></div>
        
        <div class="relative z-10 h-full max-w-7xl mx-auto px-6 flex flex-col justify-center items-center text-center">
            <span class="inline-block mb-4 px-4 py-1.5 bg-brand-orange text-white font-bold text-xs tracking-[0.3em] uppercase rounded-sm scroll-reveal opacity-0 translate-y-4">
                Visual Journey
            </span>
            <h1 class="font-heading text-5xl md:text-7xl font-black text-white leading-tight tracking-tight scroll-reveal opacity-0 translate-y-8 delay-100 uppercase">
                Life at <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">The Vision Classes.</span>
            </h1>
        </div>
    </section>

    <!-- Student Results Rotating Section (Marquee) -->
    <section class="py-12 bg-white border-y-4 border-brand-dark overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 mb-8 flex justify-between items-end">
            <div>
                <span class="text-brand-cyan font-black tracking-widest uppercase text-[10px] mb-2 block">Our Pride</span>
                <h2 class="font-heading text-3xl font-black text-brand-dark uppercase">Hall of Fame</h2>
            </div>
            <div class="hidden md:block h-px flex-grow mx-8 bg-brand-dark/10"></div>
        </div>

        <div class="relative flex overflow-x-hidden group">
            <!-- Marquee Container -->
            <div class="py-12 animate-marquee-left flex whitespace-nowrap items-center">
                @foreach($performers->merge($performers) as $performer)
                <!-- Result Item -->
                <div class="mx-10 flex items-center gap-6 group/item">
                    <div class="w-32 h-32 border-4 border-brand-dark p-1 bg-white shadow-solid-colored group-hover/item:-translate-y-2 transition-all">
                        <img src="{{ asset('uploads/performers/'.$performer->image) }}" class="w-full h-full object-contain filter grayscale group-hover/item:grayscale-0 transition-all" alt="{{ $performer->name }}">
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading font-black text-2xl text-brand-dark group-hover/item:text-brand-orange transition-colors uppercase">{{ $performer->name }}</span>
                        <span class="text-[10px] font-black text-brand-cyan uppercase tracking-widest">{{ $performer->rank }} • {{ $performer->year }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Repeated for seamlessness -->
            <div class="py-12 animate-marquee-left flex whitespace-nowrap items-center" aria-hidden="true">
                @foreach($performers->merge($performers) as $performer)
                <div class="mx-10 flex items-center gap-6 group/item">
                    <div class="w-32 h-32 border-4 border-brand-dark p-1 bg-white shadow-solid-colored group-hover/item:-translate-y-2 transition-all">
                        <img src="{{ asset('uploads/performers/'.$performer->image) }}" class="w-full h-full object-contain filter grayscale group-hover/item:grayscale-0 transition-all" alt="{{ $performer->name }}">
                    </div>
                    <div class="flex flex-col">
                        <span class="font-heading font-black text-2xl text-brand-dark group-hover/item:text-brand-orange transition-colors uppercase">{{ $performer->name }}</span>
                        <span class="text-[10px] font-black text-brand-cyan uppercase tracking-widest">{{ $performer->rank }} • {{ $performer->year }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Main Gallery Section -->
    <section class="py-24 bg-brand-bg">
        <div class="max-w-7xl mx-auto px-6">
            
            <!-- Filters -->
            <div class="flex flex-wrap justify-center gap-4 mb-16 scroll-reveal opacity-0 translate-y-8">
                <button data-filter="all" class="gallery-filter active px-8 py-3 bg-brand-dark text-white font-bold uppercase tracking-widest text-xs shadow-solid transition-all">
                    All
                </button>
                <button data-filter="classrooms" class="gallery-filter px-8 py-3 bg-white text-brand-dark border-2 border-brand-dark font-bold uppercase tracking-widest text-xs hover:bg-brand-orange hover:text-white transition-all">
                    Classrooms
                </button>
                <button data-filter="events" class="gallery-filter px-8 py-3 bg-white text-brand-dark border-2 border-brand-dark font-bold uppercase tracking-widest text-xs hover:bg-brand-orange hover:text-white transition-all">
                    Events
                </button>
                <button data-filter="activities" class="gallery-filter px-8 py-3 bg-white text-brand-dark border-2 border-brand-dark font-bold uppercase tracking-widest text-xs hover:bg-brand-orange hover:text-white transition-all">
                    Activities
                </button>
            </div>

            <!-- Gallery Grid -->
            <div id="gallery-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($galleries as $gallery)
                <div class="gallery-card group bg-white border-2 border-brand-dark shadow-solid hover:shadow-solid-colored transition-all duration-500 scroll-reveal opacity-0 translate-y-12"
                     data-category="{{ $gallery->category }}">
                    <div class="relative h-72 overflow-hidden bg-brand-dark">
                        <img src="{{ asset('uploads/gallery/'.$gallery->image) }}" 
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 filter grayscale group-hover:grayscale-0 opacity-80 group-hover:opacity-100" 
                             alt="{{ $gallery->title }}">
                        
                        <!-- Premium Badge Overlay -->
                        <div class="absolute top-4 left-4 bg-brand-dark text-white text-[10px] font-black px-3 py-1 uppercase tracking-widest z-10">
                            {{ $gallery->category }}
                        </div>

                        <!-- Hover Icon Overlay -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-20">
                            <div class="w-14 h-14 bg-brand-orange text-white flex items-center justify-center text-2xl shadow-lg border-2 border-brand-dark rotate-45 group-hover:rotate-0 transition-transform duration-500">
                                🔍
                            </div>
                        </div>
                    </div>
                    <div class="p-6 bg-white">
                        <h3 class="font-heading font-black text-xl text-brand-dark uppercase tracking-tight group-hover:text-brand-orange transition-colors">
                            {{ $gallery->title ?? 'Institute Life' }}
                        </h3>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.gallery-filter');
            const galleryCards = document.querySelectorAll('.gallery-card');

            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const filter = button.getAttribute('data-filter');

                    // Update UI
                    filterButtons.forEach(btn => {
                        btn.classList.remove('bg-brand-dark', 'text-white', 'shadow-solid');
                        btn.classList.add('bg-white', 'text-brand-dark', 'border-2', 'border-brand-dark');
                    });
                    
                    button.classList.add('bg-brand-dark', 'text-white', 'shadow-solid');
                    button.classList.remove('bg-white', 'text-brand-dark', 'border-2', 'border-brand-dark');

                    // Filter Logic
                    galleryCards.forEach(card => {
                        const category = card.getAttribute('data-category');
                        if (filter === 'all' || category === filter) {
                            card.style.display = 'block';
                            setTimeout(() => card.style.opacity = '1', 50);
                        } else {
                            card.style.opacity = '0';
                            setTimeout(() => card.style.display = 'none', 300);
                        }
                    });
                });
            });
        });
    </script>
@endsection
