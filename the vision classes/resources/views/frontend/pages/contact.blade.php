@extends('frontend.layouts.base')

@section('page-content')
    <!-- Hero Section (Premium Contact) -->
    <section class="relative w-full h-[50vh] min-h-[400px] overflow-hidden bg-brand-dark">
        <img src="{{ $site_assets['contact_hero_banner'] ?? 'https://images.unsplash.com/photo-1423666639041-f56000c27a9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80' }}" 
             class="absolute inset-0 w-full h-full object-cover opacity-30 filter grayscale" alt="Contact Banner" />
        <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/80 to-transparent"></div>
        
        <div class="relative z-10 h-full max-w-7xl mx-auto px-6 flex flex-col justify-center items-center text-center">
            <span class="inline-block mb-4 px-4 py-1.5 bg-brand-cyan text-white font-bold text-xs tracking-[0.3em] uppercase rounded-sm scroll-reveal opacity-0 translate-y-4">
                Get in Touch
            </span>
            <h1 class="font-heading text-5xl md:text-7xl font-black text-white leading-tight tracking-tight scroll-reveal opacity-0 translate-y-8 delay-100 uppercase">
                Connect with <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-orange to-brand-cyan">Excellence.</span>
            </h1>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="py-24 bg-brand-bg relative z-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 -mt-32">
                <!-- Location -->
                <div class="bg-white border-2 border-brand-dark p-10 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-12">
                    <div class="w-14 h-14 bg-brand-dark text-white flex items-center justify-center text-2xl mb-8">📍</div>
                    <h3 class="font-heading font-black text-xl text-brand-dark mb-4 uppercase tracking-wider">Visit Campus</h3>
                    <p class="text-brand-dark/60 text-sm font-bold leading-relaxed">
                        74, Ground Floor, Near Batra Medical, Old Rajinder Nagar, New Delhi
                    </p>
                </div>

                <!-- Call -->
                <div class="bg-brand-orange border-2 border-brand-dark p-10 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-12 delay-100">
                    <div class="w-14 h-14 bg-white text-brand-orange flex items-center justify-center text-2xl mb-8">📞</div>
                    <h3 class="font-heading font-black text-xl text-brand-dark mb-4 uppercase tracking-wider">Call Us</h3>
                    <p class="text-brand-dark/80 text-sm font-bold leading-relaxed mb-4">
                        <a href="tel:+917827097791">+91 78270 97791</a>
                    </p>
                    <span class="inline-block px-3 py-1 bg-brand-dark/10 text-[10px] font-black uppercase tracking-widest text-brand-dark">Mon-Sat, 9AM-6PM</span>
                </div>

                <!-- Email -->
                <div class="bg-white border-2 border-brand-dark p-10 shadow-solid hover:-translate-y-2 transition-all scroll-reveal opacity-0 translate-y-12 delay-200">
                    <div class="w-14 h-14 bg-brand-dark text-white flex items-center justify-center text-2xl mb-8">✉️</div>
                    <h3 class="font-heading font-black text-xl text-brand-dark mb-4 uppercase tracking-wider">Send Email</h3>
                    <p class="text-brand-dark/60 text-sm font-bold leading-relaxed break-words">
                        <a href="mailto:info@thevisionclasses.com">info@thevisionclasses.com</a>
                    </p>
                    <p class="text-[10px] text-brand-cyan font-black uppercase mt-4 tracking-widest">Typical reply: 2 hours</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
                <!-- Content -->
                <div class="scroll-reveal opacity-0 -translate-x-12 transition-all duration-1000">
                    <span class="inline-block mb-4 text-brand-cyan font-black tracking-widest text-xs uppercase">Message Us</span>
                    <h2 class="font-heading text-4xl lg:text-6xl font-black text-brand-dark mb-8 leading-tight">
                        Have a Question? <br/> <span class="text-brand-orange">Ask Away.</span>
                    </h2>
                    <p class="text-brand-dark/60 text-lg mb-10 leading-relaxed max-w-md">
                        Have specific questions about curriculum, facilities, or the admissions process? Fill out the form, and our counseling team will get back to you immediately.
                    </p>
                    
                    <div class="relative w-full h-48 bg-brand-bg border-2 border-brand-dark overflow-hidden flex items-center justify-center">
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
                        <span class="font-heading font-black text-6xl text-brand-dark/5 uppercase tracking-widest select-none">The Vision Classes</span>
                    </div>
                </div>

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
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-24 bg-brand-bg border-t-2 border-brand-dark overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 scroll-reveal opacity-0 translate-y-12">
            <div class="relative w-full h-[600px] border-4 border-brand-dark shadow-solid overflow-hidden group">
                <!-- Location Ping (Highlighting the marked area) -->
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-30 pointer-events-none">
                    <div class="relative flex items-center justify-center">
                        <div class="absolute w-12 h-12 bg-brand-orange/40 rounded-full animate-ping"></div>
                        <div class="absolute w-8 h-8 bg-brand-orange/60 rounded-full animate-pulse"></div>
                        <div class="w-4 h-4 bg-brand-dark border-2 border-white rounded-full shadow-lg"></div>
                        
                        <!-- Floating Tooltip -->
                        <div class="absolute bottom-full mb-4 left-1/2 -translate-x-1/2 whitespace-nowrap bg-brand-dark text-white text-[10px] font-black px-4 py-2 uppercase tracking-[0.2em] shadow-solid transform -translate-y-2 opacity-0 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-500">
                            The Vision Classes
                        </div>
                    </div>
                </div>

                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14008.114827184288!2d77.178357!3d28.64366!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d029c5f402ed3%3A0x9eaee8b64e832070!2sOld%20Rajinder%20Nagar%2C%20Rajinder%20Nagar%2C%20New%20Delhi%2C%20Delhi%20110060!5e0!3m2!1sen!2sin!4v1700000000000!5m2!1sen!2sin" 
                    width="100%" 
                    height="100%" 
                    style="border:0; filter: grayscale(1) contrast(1.2) brightness(0.9);" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    class="group-hover:grayscale-0 transition-all duration-1000 scale-[1.02] group-hover:scale-100">
                </iframe>
                
                <div class="absolute top-6 left-6 bg-brand-dark text-white px-6 py-4 font-black uppercase tracking-widest text-xs z-20">
                    Campus Location
                </div>
            </div>
        </div>
    </section>
@endsection
