<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NINEVENTORY - Premium Asset & Property Management</title>
    <!-- Favicon from Vault -->
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    
    <!-- AOS CSS for Scroll Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --font-sans: 'DM Sans', sans-serif;
            --font-display: 'Instrument Serif', serif;
        }
        .marquee {
            display: flex;
            animation: marquee 30s linear infinite;
            width: max-content;
        }
        .marquee-reverse {
            display: flex;
            animation: marquee-reverse 25s linear infinite;
            width: max-content;
        }
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        @keyframes marquee-reverse {
            0% { transform: translateX(-50%); }
            100% { transform: translateX(0%); }
        }
        
        /* Custom Text Reveal Animation override for AOS */
        [data-aos="text-reveal"] {
            clip-path: inset(100% 0 0 0);
            transform: translateY(30px);
            opacity: 0;
            filter: blur(12px);
            transition-property: clip-path, transform, opacity, filter;
        }
        [data-aos="text-reveal"].aos-animate {
            clip-path: inset(-20% 0 -20% 0);
            transform: translateY(0);
            opacity: 1;
            filter: blur(0px);
        }

        /* Override standard fade-up and fade-in to include blur */
        [data-aos="fade-up"] {
            transform: translateY(30px);
            opacity: 0;
            filter: blur(10px);
            transition-property: transform, opacity, filter;
        }
        [data-aos="fade-up"].aos-animate {
            transform: translateY(0);
            opacity: 1;
            filter: blur(0px);
        }

        [data-aos="fade-in"] {
            opacity: 0;
            filter: blur(10px);
            transition-property: opacity, filter;
        }
        [data-aos="fade-in"].aos-animate {
            opacity: 1;
            filter: blur(0px);
        }

        [data-aos="fade-left"] {
            transform: translateX(30px);
            opacity: 0;
            filter: blur(10px);
            transition-property: transform, opacity, filter;
        }
        [data-aos="fade-left"].aos-animate {
            transform: translateX(0);
            opacity: 1;
            filter: blur(0px);
        }

        [data-aos="fade-right"] {
            transform: translateX(-30px);
            opacity: 0;
            filter: blur(10px);
            transition-property: transform, opacity, filter;
        }
        [data-aos="fade-right"].aos-animate {
            transform: translateX(0);
            opacity: 1;
            filter: blur(0px);
        }

        [data-aos="zoom-y-out"] {
            transform: scaleY(1.1);
            opacity: 0;
            filter: blur(10px);
            transition-property: transform, opacity, filter;
        }
        [data-aos="zoom-y-out"].aos-animate {
            transform: scaleY(1);
            opacity: 1;
            filter: blur(0px);
        }

        [data-aos="flip-up"] {
            transform: perspective(2500px) rotateX(-20deg);
            opacity: 0;
            filter: blur(10px);
            transition-property: transform, opacity, filter;
        }
        [data-aos="flip-up"].aos-animate {
            transform: perspective(2500px) rotateX(0);
            opacity: 1;
            filter: blur(0px);
        }
    </style>
    <!-- Include Alpine.js for interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-white dark:bg-neutral-950 text-foreground selection:bg-primary/30 selection:text-primary transition-colors duration-500 overflow-x-clip">

    <!-- Premium Navigation -->
    <header x-data="{ isScrolled: false, isMobileMenuOpen: false }" 
            @scroll.window="isScrolled = (window.pageYOffset > 20)"
            :class="isScrolled ? 'bg-white/70 dark:bg-neutral-950/70 backdrop-blur-2xl' : 'bg-transparent'"
            class="fixed top-0 left-0 w-full z-[100] transition-all duration-500 py-6">
        <div class="max-w-7xl mx-auto px-6 lg:px-12 flex items-center justify-between">
            <div class="flex items-center gap-12">
                <a href="/" class="flex items-center gap-2 group">
                    <img src="/favicon.svg" alt="Nineventory" class="h-6 w-auto transition-all" />
                    <span class="font-display font-black text-xl tracking-tighter">
                        NINE<span class="text-primary">VENTORY</span>
                    </span>
                </a>
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#about" class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground/50 hover:text-primary transition-all relative group">
                        About <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#services" class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground/50 hover:text-primary transition-all relative group">
                        Services <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#partnerships" class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground/50 hover:text-primary transition-all relative group">
                        Partnerships <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#faq" class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground/50 hover:text-primary transition-all relative group">
                        FAQ <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#contact" class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground/50 hover:text-primary transition-all relative group">
                        Contact <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </nav>
            </div>
            <div class="flex items-center gap-6">
                <a href="{{ route('login') }}" class="hidden md:block text-xs font-black uppercase tracking-widest hover:text-primary transition-colors">Sign in</a>
                <a href="{{ route('register') }}" class="hidden md:flex bg-primary text-white px-8 h-12 rounded-full items-center justify-center text-[10px] font-black uppercase tracking-widest shadow-lg shadow-primary/20 hover:scale-105 transition-all">
                    Access System
                </a>
                <button @click="isMobileMenuOpen = !isMobileMenuOpen" class="md:hidden p-2 text-foreground">
                    <svg x-show="!isMobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    <svg x-show="isMobileMenuOpen" style="display: none;" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu Overlay -->
        <div x-show="isMobileMenuOpen" style="display: none;" class="absolute top-full left-0 w-full bg-white dark:bg-neutral-950 border-t border-foreground/5 p-8 md:hidden shadow-2xl">
            <div class="flex flex-col gap-6">
                <a @click="isMobileMenuOpen = false" href="#about" class="text-2xl font-display font-black tracking-tighter">About</a>
                <a @click="isMobileMenuOpen = false" href="#services" class="text-2xl font-display font-black tracking-tighter">Services</a>
                <a @click="isMobileMenuOpen = false" href="#partnerships" class="text-2xl font-display font-black tracking-tighter">Partnerships</a>
                <a @click="isMobileMenuOpen = false" href="#faq" class="text-2xl font-display font-black tracking-tighter">FAQ</a>
                <a @click="isMobileMenuOpen = false" href="#contact" class="text-2xl font-display font-black tracking-tighter">Contact</a>
                <div class="pt-6 border-t border-foreground/5 flex gap-4">
                    <a href="{{ route('login') }}" class="flex-1 h-12 border border-foreground/10 rounded-xl flex items-center justify-center text-[10px] font-black uppercase tracking-widest">Sign in</a>
                    <a href="{{ route('register') }}" class="flex-1 h-12 bg-primary text-white rounded-xl flex items-center justify-center text-[10px] font-black uppercase tracking-widest">Join</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Premium Hero Section -->
    <section class="relative min-h-[90vh] pb-24 flex flex-col justify-center overflow-hidden bg-white dark:bg-neutral-950">
        
        <!-- Subtle grid lines -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-[0.03] dark:opacity-[0.05]">
            @for ($i = 1; $i <= 8; $i++)
                <div class="absolute h-px bg-foreground" style="top: {{ 12.5 * $i }}%; left: 0; right: 0;"></div>
            @endfor
            @for ($i = 1; $i <= 12; $i++)
                <div class="absolute w-px bg-foreground" style="left: {{ 8.33 * $i }}%; top: 0; bottom: 0;"></div>
            @endfor
        </div>
        
        <div class="relative z-10 w-full max-w-7xl mx-auto px-6 lg:px-12 pt-32 pb-20 lg:pt-36 lg:pb-24 mt-8 flex flex-col lg:flex-row items-center gap-12 lg:gap-24">
            
            <!-- Left Content -->
            <div class="flex-1 w-full">
                <!-- Eyebrow -->
                <div class="mb-8" data-aos="fade-up" data-aos-duration="1000" data-aos-once="false">
                    <span class="inline-flex items-center gap-3 text-xs font-black uppercase tracking-[0.3em] text-primary">
                        <span class="w-8 h-px bg-primary/30"></span>
                        Infrastructure for modern property
                    </span>
                </div>
                
                <!-- Main headline -->
                <div class="mb-12 max-w-4xl" data-aos="text-reveal" data-aos-duration="1200" data-aos-delay="100" data-aos-once="false">
                    <h1 class="text-[clamp(2.5rem,8vw,8rem)] font-display font-black leading-[0.9] tracking-tighter">
                        <span class="block opacity-90">The platform</span>
                        <span class="block">
                            to 
                            <span class="relative inline-block text-primary" x-data="{ words: ['manage', 'monitor', 'profit', 'scale'], index: 0 }" x-init="setInterval(() => index = (index + 1) % words.length, 2500)">
                                <span x-text="words[index]" class="inline-block transition-all duration-500">manage</span>
                                <span class="absolute -bottom-2 left-0 right-0 h-2 bg-primary/10 rounded-full"></span>
                            </span>
                        </span>
                    </h1>
                </div>
                
                <!-- Description & CTAs -->
                <div class="flex flex-col gap-10" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200" data-aos-once="false">
                    <p class="text-lg lg:text-xl text-muted-foreground leading-relaxed max-w-xl font-medium">
                        Optimize your property lifecycle with a unified management protocol. 
                        Real-time tenant tracking, smart financial insights, and seamless operational flow.
                    </p>
                    <div class="flex flex-col sm:flex-row items-start gap-4">
                        <a href="{{ route('register') }}" class="bg-primary hover:bg-primary/90 text-white px-10 h-14 rounded-full flex items-center gap-2 font-black uppercase tracking-widest shadow-lg shadow-primary/20 hover:shadow-primary/40 transition-all hover:scale-105 active:scale-95 group">
                            Get Started
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('login') }}" class="px-10 h-14 rounded-full border border-foreground/10 hover:bg-foreground/5 flex items-center font-black uppercase tracking-widest transition-all">
                            View System
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Content / Terminal (Hidden on Mobile) -->
            <div class="hidden lg:flex flex-1 w-full justify-end items-center relative" data-aos="fade-left" data-aos-duration="1200" data-aos-delay="300" data-aos-once="false">
               <div class="absolute inset-0 bg-primary/5 blur-[100px] rounded-full pointer-events-none"></div>
               <!-- Decorative terminal -->
               <div class="relative w-full max-w-lg bg-neutral-950 rounded-2xl p-6 md:p-8 font-mono overflow-hidden border border-white/10 shadow-2xl rotate-2 hover:rotate-0 transition-transform duration-500">
                  <div class="flex gap-2 mb-6 border-b border-white/10 pb-4 items-center">
                     <div class="w-3.5 h-3.5 rounded-full bg-red-500"></div>
                     <div class="w-3.5 h-3.5 rounded-full bg-yellow-500"></div>
                     <div class="w-3.5 h-3.5 rounded-full bg-green-500"></div>
                     <div class="ml-4 text-white/50 font-mono text-xs tracking-widest">nineventory.my.id</div>
                  </div>
                  <div class="space-y-3 text-sm md:text-base leading-relaxed tracking-tight">
                     <p class="text-green-400">~/nineventory.my.id $ <span class="text-white/80">init --deploy</span></p>
                     <p class="text-white/50">> Establishing secure protocol...</p>
                     <p class="text-white/50">> Connecting to intelligence core...</p>
                     <p class="text-primary">> SYSTEM ONLINE. Operations synced.</p>
                     <p class="text-white/50">> Running financial analytics stream...</p>
                     <p class="text-orange-400">> 98% occupancy rate confirmed.</p>
                     <div class="flex items-center gap-2 mt-6">
                        <p class="text-green-400">~/nineventory.my.id $</p>
                        <p class="w-2.5 h-5 bg-white/50 animate-pulse"></p>
                     </div>
                  </div>
               </div>
            </div>

        </div>
        
        <!-- Stats marquee -->
        <div class="absolute bottom-0 left-0 right-0 border-t border-foreground/5 py-5 bg-foreground/[0.02] backdrop-blur-sm overflow-hidden z-20" data-aos="fade-in" data-aos-duration="1500" data-aos-delay="400" data-aos-once="false">
            <div class="marquee">
                <div class="flex gap-16 items-center flex-shrink-0 px-8">
                    @php
                        $stats = [
                            ['value' => '100%', 'label' => 'Room Visibility', 'company' => 'TRUSTED'],
                            ['value' => '98%', 'label' => 'Uptime Guaranteed', 'company' => 'RELIABLE'],
                            ['value' => 'AI', 'label' => 'Powered Analytics', 'company' => 'SMART'],
                            ['value' => 'MySQL', 'label' => 'Infrastructure', 'company' => 'ROBUST'],
                            ['value' => 'Laravel 12', 'label' => 'Performance', 'company' => 'SPEED'],
                        ];
                    @endphp
                    @foreach($stats as $stat)
                        <div class="flex items-baseline gap-4 opacity-50 hover:opacity-100 transition-opacity">
                            <span class="text-3xl font-display font-black">{{ $stat['value'] }}</span>
                            <span class="text-[10px] text-muted-foreground font-black uppercase tracking-widest flex flex-col">
                                {{ $stat['label'] }}
                                <span class="text-[8px] opacity-50">{{ $stat['company'] }}</span>
                            </span>
                        </div>
                    @endforeach
                </div>
                <!-- Duplicate for seamless loop -->
                <div class="flex gap-16 items-center flex-shrink-0 px-8">
                    @foreach($stats as $stat)
                        <div class="flex items-baseline gap-4 opacity-50 hover:opacity-100 transition-opacity">
                            <span class="text-3xl font-display font-black">{{ $stat['value'] }}</span>
                            <span class="text-[10px] text-muted-foreground font-black uppercase tracking-widest flex flex-col">
                                {{ $stat['label'] }}
                                <span class="text-[8px] opacity-50">{{ $stat['company'] }}</span>
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Premium Features Section -->
    <section id="about" class="py-32 relative bg-white dark:bg-neutral-950 overflow-hidden">
      <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <!-- Header grid -->
        <div class="grid lg:grid-cols-2 gap-16 mb-24 items-end">
          <div>
            <div class="mb-8" data-aos="fade-up" data-aos-duration="1000" data-aos-once="false">
                <span class="inline-flex items-center gap-3 text-xs font-black uppercase tracking-[0.3em] text-primary">
                    <span class="w-8 h-px bg-primary/30"></span>
                    About Us
                </span>
            </div>
            <h2 class="text-5xl lg:text-7xl font-display font-black leading-[0.95] tracking-tighter mb-4" data-aos="text-reveal" data-aos-duration="1000" data-aos-once="false">
              The <span class="text-primary underline decoration-primary/20 underline-offset-[12px]">Complete</span><br/>Boarding System
            </h2>
          </div>
          <p class="text-lg text-muted-foreground font-medium leading-relaxed max-w-lg" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100" data-aos-once="false">
            We simplify boarding house and room rental operations. A unified approach that adapts to your management style, handling bookings, tenant relations, and billing with ease.
          </p>
        </div>

        <!-- Feature Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-0 border border-foreground/5 bg-foreground/5">
          <!-- Feature 1 -->
          <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="0" data-aos-once="false" class="bg-white dark:bg-neutral-950 p-10 border border-foreground/5 group hover:bg-foreground/[0.02] transition-colors relative overflow-hidden">
            <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-primary/20 transition-all group-hover:w-full group-hover:h-full group-hover:border-primary/40 group-hover:opacity-10 pointer-events-none"></div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-10 transition-transform group-hover:scale-110 bg-primary text-white">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
            </div>
            <h3 class="text-2xl font-display font-black tracking-tight mb-4">Operational Velocity</h3>
            <p class="text-sm text-muted-foreground font-medium leading-relaxed mb-8">
              High-performance processing of tenant state changes with zero latency.
            </p>
          </div>

          <!-- Feature 2 -->
          <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="100" data-aos-once="false" class="bg-white dark:bg-neutral-950 p-10 border border-foreground/5 group hover:bg-foreground/[0.02] transition-colors relative overflow-hidden">
            <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-primary/20 transition-all group-hover:w-full group-hover:h-full group-hover:border-primary/40 group-hover:opacity-10 pointer-events-none"></div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-10 transition-transform group-hover:scale-110 bg-foreground/5 text-foreground">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3 class="text-2xl font-display font-black tracking-tight mb-4">Security Protocol</h3>
            <p class="text-sm text-muted-foreground font-medium leading-relaxed mb-8">
              Enterprise-grade authorization layers protecting every financial transaction.
            </p>
          </div>

          <!-- Feature 3 -->
          <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="200" data-aos-once="false" class="bg-white dark:bg-neutral-950 p-10 border border-foreground/5 group hover:bg-foreground/[0.02] transition-colors relative overflow-hidden">
            <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-primary/20 transition-all group-hover:w-full group-hover:h-full group-hover:border-primary/40 group-hover:opacity-10 pointer-events-none"></div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-10 transition-transform group-hover:scale-110 bg-primary text-white">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>
            </div>
            <h3 class="text-2xl font-display font-black tracking-tight mb-4">AI Core Intelligence</h3>
            <p class="text-sm text-muted-foreground font-medium leading-relaxed mb-8">
              Predictive analytics and context-aware insights for profit optimization.
            </p>
          </div>

          <!-- Feature 4 -->
          <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="300" data-aos-once="false" class="bg-white dark:bg-neutral-950 p-10 border border-foreground/5 group hover:bg-foreground/[0.02] transition-colors relative overflow-hidden">
            <div class="absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-primary/20 transition-all group-hover:w-full group-hover:h-full group-hover:border-primary/40 group-hover:opacity-10 pointer-events-none"></div>
            <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-10 transition-transform group-hover:scale-110 bg-foreground/5 text-foreground">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
            </div>
            <h3 class="text-2xl font-display font-black tracking-tight mb-4">Robust Data Tier</h3>
            <p class="text-sm text-muted-foreground font-medium leading-relaxed mb-8">
              MySQL backed persistence with strict integrity and audit trails.
            </p>
          </div>
        </div>

        <!-- Intelligence Highlight Section -->
        <div id="services" data-aos="zoom-y-out" data-aos-duration="1200" data-aos-once="false" class="mt-32 relative rounded-[3rem] overflow-hidden border border-foreground/5 shadow-2xl">
           <div class="absolute inset-0 bg-neutral-100 dark:bg-black noise-overlay pointer-events-none"></div>
           <div class="relative z-10 grid lg:grid-cols-2">
              <div class="p-12 lg:p-20 flex flex-col justify-center">
                 <div class="mb-8" data-aos="fade-up" data-aos-duration="1000" data-aos-once="false">
                    <span class="inline-flex items-center gap-3 text-xs font-black uppercase tracking-[0.3em] text-primary">
                        <span class="w-8 h-px bg-primary/30"></span>
                        Our Services
                    </span>
                 </div>
                 <h2 class="text-5xl lg:text-7xl font-display font-black leading-[0.95] tracking-tighter mb-8" data-aos="text-reveal" data-aos-duration="1000" data-aos-once="false">
                    End-to-End <span class="text-primary underline decoration-primary/20 underline-offset-[12px]">Property</span><br/>Management
                 </h2>
                 <p class="text-muted-foreground font-medium leading-relaxed mb-10" data-aos="fade-up" data-aos-delay="200" data-aos-once="false">
                   From online bookings to automated invoicing, our service layer takes care of the operational heavy lifting so you can focus on scaling your room inventory.
                 </p>
                 <div class="flex gap-4" data-aos="fade-up" data-aos-delay="300" data-aos-once="false">
                    <div class="w-1/2 p-6 rounded-2xl bg-white dark:bg-neutral-950 border-sketch">
                       <p class="text-2xl font-black text-primary">94%</p>
                       <p class="text-[10px] font-black uppercase tracking-widest text-muted-foreground">Accuracy Rate</p>
                    </div>
                    <div class="w-1/2 p-6 rounded-2xl bg-white dark:bg-neutral-950 border-sketch">
                       <p class="text-2xl font-black text-primary">60%</p>
                       <p class="text-[10px] font-black uppercase tracking-widest text-muted-foreground">Vacancy Reduction</p>
                    </div>
                 </div>
              </div>
              <div class="bg-primary/5 p-12 lg:p-20 relative min-h-[400px] flex items-center justify-center">
                  <!-- Decorative terminal/code look -->
                  <div class="w-full h-full bg-neutral-950 rounded-2xl p-6 font-mono text-xs overflow-hidden border border-white/10 shadow-2xl" data-aos="flip-up" data-aos-duration="1000" data-aos-once="false">
                     <div class="flex gap-2 mb-4 border-b border-white/5 pb-2">
                        <div class="w-2 h-2 rounded-full bg-red-500/50"></div>
                        <div class="w-2 h-2 rounded-full bg-yellow-500/50"></div>
                        <div class="w-2 h-2 rounded-full bg-green-500/50"></div>
                     </div>
                     <p class="text-green-500 mb-2">/usr/bin/intelligence --scan --deep</p>
                     <p class="text-white/60 mb-1">Scanning tenant records...</p>
                     <p class="text-white/60 mb-1">Found 148 active tenants across 12 properties.</p>
                     <p class="text-orange-400 mb-1">ALERT: Sector-9 occupancy below threshold (12%)</p>
                     <p class="text-primary mb-1">PROPOSAL: Initiate targeted marketing #51-A</p>
                     <p class="text-white/20 mt-4 animate-pulse">_</p>
                  </div>
              </div>
           </div>
        </div>
      </div>
    </section>

    <!-- Premium Global Reach Section -->
    <section id="partnerships" class="py-32 relative bg-white dark:bg-neutral-950 overflow-hidden">
       <div class="max-w-7xl mx-auto px-6 lg:px-12 grid lg:grid-cols-2 gap-24 items-center relative z-10">
          <div class="relative" data-aos="fade-right" data-aos-duration="1000" data-aos-once="false">
             <div class="aspect-square relative rounded-full border border-foreground/5 p-8 group flex items-center justify-center overflow-visible">
                <div class="absolute inset-0 bg-primary/10 blur-[80px] rounded-full scale-75 opacity-50 group-hover:opacity-100 group-hover:scale-100 transition-all duration-700 pointer-events-none"></div>
                <div class="relative w-full h-full rounded-full border border-foreground/10 overflow-hidden flex items-center justify-center bg-white dark:bg-neutral-950 z-10">
                   <img src="/assets/images/world.png" alt="World Map" class="absolute inset-0 w-full h-full object-cover opacity-20 group-hover:scale-110 transition-transform duration-[2s]" />
                   <div class="relative z-20 text-center space-y-2">
                      <p class="text-6xl font-display font-black">127</p>
                      <p class="text-[10px] font-black uppercase tracking-[0.3em]">Property Partners</p>
                   </div>
                </div>
             </div>
          </div>
          <div data-aos="fade-left" data-aos-duration="1000" data-aos-once="false">
             <div class="mb-8">
                <span class="inline-flex items-center gap-3 text-xs font-black uppercase tracking-[0.3em] text-primary">
                    <span class="w-8 h-px bg-primary/30"></span>
                    Partnerships
                </span>
             </div>
             <h2 class="text-5xl lg:text-7xl font-display font-black leading-[0.95] tracking-tighter mb-10" data-aos="text-reveal" data-aos-duration="1000" data-aos-once="false">
                Trusted by <br/><span class="text-primary underline decoration-primary/20 underline-offset-[12px]">Owners</span>
             </h2>
             <p class="text-lg text-muted-foreground font-medium leading-relaxed mb-12 max-w-lg" data-aos="fade-up" data-aos-delay="100" data-aos-once="false">
                We empower boarding house owners across the nation. Join our growing network of property managers who have scaled their operations using our unified platform.
             </p>
             <div class="grid grid-cols-2 gap-8" data-aos="fade-up" data-aos-delay="200" data-aos-once="false">
                <div class="space-y-2">
                   <h4 class="text-[10px] font-black uppercase tracking-widest text-foreground">Secure Vault</h4>
                   <p class="text-xs text-muted-foreground font-medium leading-relaxed">Data is encrypted at rest and in transit using advanced protocols.</p>
                </div>
                <div class="space-y-2">
                   <h4 class="text-[10px] font-black uppercase tracking-widest text-foreground">Open Relay</h4>
                   <p class="text-xs text-muted-foreground font-medium leading-relaxed">Connect external services via our robust API infrastructure.</p>
                </div>
             </div>
          </div>
       </div>
    </section>

    <!-- Premium FAQ Section -->
    <section id="faq" class="py-32 relative bg-neutral-50 dark:bg-neutral-900/20 overflow-hidden">
        <div class="max-w-4xl mx-auto px-6 lg:px-12 relative z-10">
            <div class="text-center mb-16">
                <div class="mb-6 flex justify-center" data-aos="fade-up" data-aos-duration="1000" data-aos-once="false">
                    <span class="inline-flex items-center gap-3 text-xs font-black uppercase tracking-[0.3em] text-primary">
                        <span class="w-8 h-px bg-primary/30"></span>
                        FAQ
                        <span class="w-8 h-px bg-primary/30"></span>
                    </span>
                </div>
                <h2 class="text-5xl lg:text-7xl font-display font-black leading-[0.95] tracking-tighter" data-aos="text-reveal" data-aos-duration="1000" data-aos-once="false">
                    Common <span class="text-primary underline decoration-primary/20 underline-offset-[12px]">Questions</span>
                </h2>
            </div>
            
            <div class="space-y-4" x-data="{ activeAccordion: null }">
                <!-- FAQ 1 -->
                <div class="bg-white dark:bg-neutral-950 border border-foreground/5 rounded-2xl overflow-hidden transition-all duration-300" data-aos="fade-up" data-aos-duration="800" data-aos-delay="0" data-aos-once="false">
                    <button @click="activeAccordion = activeAccordion === 1 ? null : 1" class="w-full px-8 py-6 text-left flex justify-between items-center focus:outline-none group">
                        <span class="font-display font-bold text-xl tracking-tight group-hover:text-primary transition-colors">How do I register a new tenant?</span>
                        <div class="relative w-5 h-5 text-primary flex-shrink-0 ml-4">
                            <svg class="absolute inset-0 transform transition-all duration-300" :class="activeAccordion === 1 ? 'rotate-90 opacity-0 scale-50' : 'rotate-0 opacity-100 scale-100'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <svg class="absolute inset-0 transform transition-all duration-300" :class="activeAccordion === 1 ? 'rotate-0 opacity-100 scale-100' : '-rotate-90 opacity-0 scale-50'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                        </div>
                    </button>
                    <div x-show="activeAccordion === 1" style="display: none;">
                        <div class="px-8 pb-6 text-muted-foreground font-medium leading-relaxed">
                            Simply log into the dashboard, navigate to the Tenant Registry, and click on "Add New Tenant". You can upload their ID documents and set up billing cycles instantly.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="bg-white dark:bg-neutral-950 border border-foreground/5 rounded-2xl overflow-hidden transition-all duration-300" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100" data-aos-once="false">
                    <button @click="activeAccordion = activeAccordion === 2 ? null : 2" class="w-full px-8 py-6 text-left flex justify-between items-center focus:outline-none group">
                        <span class="font-display font-bold text-xl tracking-tight group-hover:text-primary transition-colors">Does the system track overdue payments?</span>
                        <div class="relative w-5 h-5 text-primary flex-shrink-0 ml-4">
                            <svg class="absolute inset-0 transform transition-all duration-300" :class="activeAccordion === 2 ? 'rotate-90 opacity-0 scale-50' : 'rotate-0 opacity-100 scale-100'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <svg class="absolute inset-0 transform transition-all duration-300" :class="activeAccordion === 2 ? 'rotate-0 opacity-100 scale-100' : '-rotate-90 opacity-0 scale-50'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                        </div>
                    </button>
                    <div x-show="activeAccordion === 2" style="display: none;">
                        <div class="px-8 pb-6 text-muted-foreground font-medium leading-relaxed">
                            Yes, our AI-driven financial analytics module automatically flags late payments and can send automated WhatsApp/Email reminders to tenants 3 days prior to due dates.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="bg-white dark:bg-neutral-950 border border-foreground/5 rounded-2xl overflow-hidden transition-all duration-300" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200" data-aos-once="false">
                    <button @click="activeAccordion = activeAccordion === 3 ? null : 3" class="w-full px-8 py-6 text-left flex justify-between items-center focus:outline-none group">
                        <span class="font-display font-bold text-xl tracking-tight group-hover:text-primary transition-colors">Can tenants access their own portal?</span>
                        <div class="relative w-5 h-5 text-primary flex-shrink-0 ml-4">
                            <svg class="absolute inset-0 transform transition-all duration-300" :class="activeAccordion === 3 ? 'rotate-90 opacity-0 scale-50' : 'rotate-0 opacity-100 scale-100'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            <svg class="absolute inset-0 transform transition-all duration-300" :class="activeAccordion === 3 ? 'rotate-0 opacity-100 scale-100' : '-rotate-90 opacity-0 scale-50'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                        </div>
                    </button>
                    <div x-show="activeAccordion === 3" style="display: none;">
                        <div class="px-8 pb-6 text-muted-foreground font-medium leading-relaxed">
                            Absolutely. Tenants have access to their own specialized dashboard where they can review lease agreements, view payment history, and report maintenance issues.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Premium Contact Section -->
    <section id="contact" class="py-32 relative bg-white dark:bg-neutral-950 overflow-hidden">
      <!-- Background patterns -->
      <div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.05] pointer-events-none">
        <div class="absolute top-0 left-0 w-full h-px bg-foreground" style="top: 25%"></div>
        <div class="absolute top-0 left-0 w-full h-px bg-foreground" style="top: 50%"></div>
        <div class="absolute top-0 left-0 w-full h-px bg-foreground" style="top: 75%"></div>
      </div>

      <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
        <div class="grid lg:grid-cols-2 gap-24">
          <div data-aos="fade-right" data-aos-duration="1000" data-aos-once="false">
            <div class="mb-8">
                <span class="inline-flex items-center gap-3 text-xs font-black uppercase tracking-[0.3em] text-primary">
                    <span class="w-8 h-px bg-primary/30"></span>
                    Contact Us
                </span>
            </div>
            <h2 class="text-5xl lg:text-7xl font-display font-black leading-[0.95] tracking-tighter mb-12" data-aos="text-reveal" data-aos-duration="1000" data-aos-once="false">
              Get in <br/><span class="text-primary underline decoration-primary/20 underline-offset-[12px]">Touch</span>
            </h2>
            
            <p class="text-lg text-muted-foreground font-medium leading-relaxed max-w-md mb-16" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100" data-aos-once="false">
              Reach out to our intelligence team for protocol support or enterprise inquiries. We maintain active sessions 24/7.
            </p>

            <div class="space-y-10">
              <div class="flex items-center gap-6 group">
                <div class="w-12 h-12 rounded-2xl bg-foreground/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                </div>
                <div>
                  <p class="text-[10px] font-black uppercase tracking-widest text-muted-foreground mb-1">Transmission Channel</p>
                  <p class="text-lg font-display font-black tracking-tight">anzadevs@gmail.com</p>
                </div>
              </div>
              
              <div class="flex items-center gap-6 group">
                <div class="w-12 h-12 rounded-2xl bg-foreground/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </div>
                <div>
                  <p class="text-[10px] font-black uppercase tracking-widest text-muted-foreground mb-1">Voice Protocol</p>
                  <p class="text-lg font-display font-black tracking-tight">+62 858 6042 8370</p>
                </div>
              </div>

              <div class="flex items-center gap-6 group">
                <div class="w-12 h-12 rounded-2xl bg-foreground/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div>
                  <p class="text-[10px] font-black uppercase tracking-widest text-muted-foreground mb-1">Command Center</p>
                  <p class="text-lg font-display font-black tracking-tight">Yogyakarta, Indonesia</p>
                </div>
              </div>
            </div>
          </div>

          <div data-aos="fade-left" data-aos-duration="1000" data-aos-once="false" class="bg-neutral-50 dark:bg-black/50 p-8 lg:p-12 rounded-[2.5rem] border border-foreground/5 noise-overlay relative">
             <form class="space-y-8 relative z-10">
                <div class="grid md:grid-cols-2 gap-8">
                   <div class="space-y-3">
                     <label class="text-[10px] font-black uppercase tracking-[0.2em] text-muted-foreground ml-1">Identity Name</label>
                     <input type="text" class="w-full h-14 bg-white dark:bg-neutral-950 border border-foreground/10 rounded-2xl px-6 text-sm placeholder:text-muted-foreground/30 focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-medium" placeholder="Full name">
                   </div>
                   <div class="space-y-3">
                     <label class="text-[10px] font-black uppercase tracking-[0.2em] text-muted-foreground ml-1">Relay Email</label>
                     <input type="email" class="w-full h-14 bg-white dark:bg-neutral-950 border border-foreground/10 rounded-2xl px-6 text-sm placeholder:text-muted-foreground/30 focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-medium" placeholder="your@email.com">
                   </div>
                </div>
                <div class="space-y-3">
                  <label class="text-[10px] font-black uppercase tracking-[0.2em] text-muted-foreground ml-1">Subject Protocol</label>
                  <input type="text" class="w-full h-14 bg-white dark:bg-neutral-950 border border-foreground/10 rounded-2xl px-6 text-sm placeholder:text-muted-foreground/30 focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all font-medium" placeholder="Inquiry topic">
                </div>
                <div class="space-y-3">
                   <label class="text-[10px] font-black uppercase tracking-[0.2em] text-muted-foreground ml-1">Message Content</label>
                   <textarea rows="5" class="w-full bg-white dark:bg-neutral-950 border border-foreground/10 rounded-2xl p-6 text-sm placeholder:text-muted-foreground/30 focus:outline-none focus:ring-4 focus:ring-primary/10 focus:border-primary transition-all resize-none font-medium" placeholder="Tell us about your requirements..."></textarea>
                </div>
                <button type="button" class="w-full bg-primary text-white h-16 rounded-2xl font-black uppercase tracking-widest flex items-center justify-center gap-3 hover:scale-[1.02] active:scale-[0.98] transition-all shadow-xl shadow-primary/20">
                   Transmit Signal
                   <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                </button>
             </form>
          </div>
        </div>
      </div>
    </section>

    <!-- Premium Footer Section -->
    <footer class="bg-white dark:bg-neutral-950 pt-16 relative overflow-hidden flex flex-col justify-between" data-aos="fade-up" data-aos-duration="1000" data-aos-once="false">
      
      <!-- Content -->
      <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10 w-full mb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-12 lg:gap-16">
          <div class="lg:col-span-3 space-y-6">
            <a href="/" class="flex items-center gap-2 group">
              <img src="/favicon.svg" alt="Nineventory" class="h-8 w-auto transition-all" />
              <span class="font-display font-black text-2xl tracking-tighter">
                 NINE<span class="text-primary">VENTORY</span>
              </span>
            </a>
            <p class="text-sm text-muted-foreground font-medium leading-relaxed max-w-sm">
              The definitive protocol for modern property management. Scale your property flow with intelligent systems and robust infrastructure.
            </p>
            <div class="flex gap-3">
               <a href="#" class="w-10 h-10 rounded-lg bg-foreground/[0.03] flex items-center justify-center text-muted-foreground hover:bg-primary hover:text-white transition-all">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.24c3-.34 6-1.5 6-6.72a5.4 5.4 0 0 0-1.5-3.88 5 5 0 0 0-.15-3.8s-1.18-.38-3.9 1.45a13.3 13.3 0 0 0-7 0c-2.72-1.83-3.9-1.45-3.9-1.45a5 5 0 0 0-.15 3.8 5.4 5.4 0 0 0-1.5 3.88c0 5.22 3 6.38 6 6.72a4.8 4.8 0 0 0-1 3.24v4"/></svg>
               </a>
               <a href="#" class="w-10 h-10 rounded-lg bg-foreground/[0.03] flex items-center justify-center text-muted-foreground hover:bg-primary hover:text-white transition-all">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
               </a>
               <a href="#" class="w-10 h-10 rounded-lg bg-foreground/[0.03] flex items-center justify-center text-muted-foreground hover:bg-primary hover:text-white transition-all">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
               </a>
            </div>
          </div>
          
          <div class="space-y-5">
            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground">Platform</h4>
            <ul class="space-y-2.5">
              <li><a href="#about" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">About <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
              <li><a href="#services" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Services <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
              <li><a href="#" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Pricing <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
            </ul>
          </div>

          <div class="space-y-5">
            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground">Organization</h4>
            <ul class="space-y-2.5">
              <li><a href="#partnerships" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Partnerships <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
              <li><a href="#faq" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">FAQ <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
              <li><a href="#" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Security <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
            </ul>
          </div>

          <div class="space-y-5">
            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground">Support</h4>
            <ul class="space-y-2.5">
              <li><a href="#contact" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Contact <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
              <li><a href="#" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Help Center <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
              <li><a href="#" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Protocol <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
            </ul>
          </div>
        </div>

        </div>
      </div>

      <!-- Footer Bottom with Watermark -->
      <div class="w-full relative mt-16">
          <!-- The Divider and Text -->
          <div class="relative w-full border-t border-foreground/20 pb-12 pt-12 px-6 lg:px-12 max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8 md:gap-6">
              
              <!-- The Watermark -->
              <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[100vw] overflow-hidden text-center pointer-events-none select-none z-0">
                  <!-- Light mode watermark -->
                  <span class="text-[16vw] leading-none font-display font-black tracking-tighter text-transparent dark:hidden opacity-30" style="-webkit-text-stroke: 2px rgba(0,0,0,0.15); white-space: nowrap;">
                    NINEVENTORY
                  </span>
                  <!-- Dark mode watermark -->
                  <span class="text-[16vw] leading-none font-display font-black tracking-tighter text-transparent hidden dark:inline opacity-20" style="-webkit-text-stroke: 2px rgba(255,255,255,0.15); white-space: nowrap;">
                    NINEVENTORY
                  </span>
              </div>

              <p class="text-[10px] font-black uppercase tracking-[0.3em] text-foreground relative z-10 font-medium text-center md:text-left leading-relaxed">
                &copy; {{ date('Y') }} NINEVENTORY. ENGINEERED BY <a href="https://www.anzdev.space" target="_blank" class="hover:text-primary transition-colors underline decoration-foreground/20 underline-offset-4 font-black">ANZADEV.SPACE</a>.<br class="block md:hidden" /> ALL SESSIONS RECORDED.
              </p>
              <div class="flex gap-8 text-[10px] font-black uppercase tracking-[0.1em] text-foreground relative z-10 font-medium justify-center md:justify-end w-full md:w-auto">
                 <div class="flex items-center gap-2">
                    <div class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></div>
                    <span>LARAVEL v{{ app()->version() }}</span>
                 </div>
              </div>
          </div>
      </div>
    </footer>

    <!-- Initialize AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            offset: 120, // Offset (in px) from the original trigger point
            delay: 0, // Values from 0 to 3000, with step 50ms
            duration: 1500, // Make animations ultra smooth and long
            easing: 'ease-out-cubic', // Use standard ultra-smooth cubic easing
            once: false, // Whether animation should happen only once - while scrolling down
            mirror: true, // Whether elements should animate out while scrolling past them
        });
    </script>
</body>
</html>
