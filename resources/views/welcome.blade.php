<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RentKos - Premium Kos Management</title>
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
                    <img src="/favicon.svg" alt="RentKos" class="w-6 h-6 grayscale group-hover:grayscale-0 transition-all" />
                    <span class="font-display font-black text-xl tracking-tighter">
                        RENT<span class="text-primary">KOS</span>
                    </span>
                </a>
                <nav class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground/50 hover:text-primary transition-all relative group">
                        Features <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#intelligence" class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground/50 hover:text-primary transition-all relative group">
                        Intelligence <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                    <a href="#contact" class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground/50 hover:text-primary transition-all relative group">
                        Terminal <span class="absolute -bottom-1 left-0 w-0 h-px bg-primary transition-all duration-300 group-hover:w-full"></span>
                    </a>
                </nav>
            </div>
            <div class="flex items-center gap-6">
                <a href="{{ route('login') }}" class="hidden md:block text-xs font-black uppercase tracking-widest hover:text-primary transition-colors">Sign in</a>
                <a href="{{ route('register') }}" class="hidden md:flex bg-primary text-white px-8 h-12 rounded-full items-center justify-center text-[10px] font-black uppercase tracking-widest shadow-lg shadow-primary/20 hover:scale-105 transition-all">
                    Access Dashboard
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
                <a href="#features" class="text-2xl font-display font-black tracking-tighter">Features</a>
                <a href="#intelligence" class="text-2xl font-display font-black tracking-tighter">Intelligence</a>
                <a href="#contact" class="text-2xl font-display font-black tracking-tighter">Terminal</a>
                <div class="pt-6 border-t border-foreground/5 flex gap-4">
                    <a href="{{ route('login') }}" class="flex-1 h-12 border border-foreground/10 rounded-xl flex items-center justify-center text-[10px] font-black uppercase tracking-widest">Sign in</a>
                    <a href="{{ route('register') }}" class="flex-1 h-12 bg-primary text-white rounded-xl flex items-center justify-center text-[10px] font-black uppercase tracking-widest">Join</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Premium Hero Section -->
    <section class="relative min-h-[90vh] flex flex-col justify-center overflow-hidden bg-white dark:bg-neutral-950">
        
        <!-- Subtle grid lines -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-[0.03] dark:opacity-[0.05]">
            @for ($i = 1; $i <= 8; $i++)
                <div class="absolute h-px bg-foreground" style="top: {{ 12.5 * $i }}%; left: 0; right: 0;"></div>
            @endfor
            @for ($i = 1; $i <= 12; $i++)
                <div class="absolute w-px bg-foreground" style="left: {{ 8.33 * $i }}%; top: 0; bottom: 0;"></div>
            @endfor
        </div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 py-32 lg:py-40 mt-16">
            <!-- Eyebrow -->
            <div class="mb-8" data-aos="fade-up" data-aos-duration="1000" data-aos-once="false">
                <span class="inline-flex items-center gap-3 text-xs font-black uppercase tracking-[0.3em] text-primary">
                    <span class="w-8 h-px bg-primary/30"></span>
                    Infrastructure for modern kost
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
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-24 items-end" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200" data-aos-once="false">
                <p class="text-lg lg:text-xl text-muted-foreground leading-relaxed max-w-xl font-medium">
                    Optimize your boarding house lifecycle with a unified management protocol. 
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
        
        <!-- Stats marquee -->
        <div class="absolute bottom-12 left-0 right-0 border-y border-foreground/5 py-4 bg-foreground/[0.02] backdrop-blur-sm overflow-hidden" data-aos="fade-in" data-aos-duration="1500" data-aos-delay="400" data-aos-once="false">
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
    <section id="features" class="py-32 relative bg-white dark:bg-neutral-950 overflow-hidden">
      <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <!-- Header grid -->
        <div class="grid lg:grid-cols-2 gap-16 mb-24 items-end">
          <div data-aos="text-reveal" data-aos-duration="1000" data-aos-once="false">
            <span class="text-[10px] font-black uppercase tracking-[0.4em] text-primary mb-6 block">Capabilities</span>
            <h2 class="text-5xl lg:text-7xl font-display font-black leading-[0.95] tracking-tighter">
              The <span class="text-primary underline decoration-primary/20 underline-offset-[12px]">Intelligence</span><br/>Infrastructure
            </h2>
          </div>
          <p class="text-lg text-muted-foreground font-medium leading-relaxed max-w-lg" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100" data-aos-once="false">
            A modular approach to kost management. Build workflows that adapt to your operational tempo, from real-time tenant tracking to automated financial reporting.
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
        <div id="intelligence" data-aos="zoom-y-out" data-aos-duration="1200" data-aos-once="false" class="mt-32 relative rounded-[3rem] overflow-hidden border border-foreground/5 shadow-2xl">
           <div class="absolute inset-0 bg-neutral-100 dark:bg-black noise-overlay pointer-events-none"></div>
           <div class="relative z-10 grid lg:grid-cols-2">
              <div class="p-12 lg:p-20 flex flex-col justify-center">
                 <h3 class="text-4xl lg:text-5xl font-display font-black tracking-tighter mb-8" data-aos="text-reveal" data-aos-duration="1000" data-aos-once="false">Predictive Analytics <span class="text-primary">&</span> AI Insights</h3>
                 <p class="text-muted-foreground font-medium leading-relaxed mb-10" data-aos="fade-up" data-aos-delay="200" data-aos-once="false">
                   Stop reacting to vacancies. Start anticipating needs with our embedded AI engine. It analyzes historical patterns to suggest optimal room pricing.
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
            <span class="text-[10px] font-black uppercase tracking-[0.4em] text-primary mb-6 block">Communication</span>
            <h2 class="text-5xl lg:text-7xl font-display font-black underline decoration-primary/20 underline-offset-[12px] tracking-tighter mb-12" data-aos="text-reveal" data-aos-duration="1200" data-aos-once="false">
              Connect to the <br/>Terminal
            </h2>
            
            <p class="text-lg text-muted-foreground font-medium leading-relaxed max-w-md mb-16">
              Reach out to our intelligence team for protocol support or enterprise inquiries. We maintain active sessions 24/7.
            </p>

            <div class="space-y-10">
              <div class="flex items-center gap-6 group">
                <div class="w-12 h-12 rounded-2xl bg-foreground/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                </div>
                <div>
                  <p class="text-[10px] font-black uppercase tracking-widest text-muted-foreground mb-1">Transmission Channel</p>
                  <p class="text-lg font-display font-black tracking-tight">contact@rentkos.com</p>
                </div>
              </div>
              
              <div class="flex items-center gap-6 group">
                <div class="w-12 h-12 rounded-2xl bg-foreground/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </div>
                <div>
                  <p class="text-[10px] font-black uppercase tracking-widest text-muted-foreground mb-1">Voice Protocol</p>
                  <p class="text-lg font-display font-black tracking-tight">+62 812 3456 7890</p>
                </div>
              </div>

              <div class="flex items-center gap-6 group">
                <div class="w-12 h-12 rounded-2xl bg-foreground/5 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <div>
                  <p class="text-[10px] font-black uppercase tracking-widest text-muted-foreground mb-1">Command Center</p>
                  <p class="text-lg font-display font-black tracking-tight">Jakarta, Indonesia</p>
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
    <footer class="bg-white dark:bg-neutral-950 border-t border-foreground/5 py-16 relative overflow-hidden" data-aos="fade-up" data-aos-duration="1000" data-aos-once="false">
      <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-12 lg:gap-16">
          <div class="lg:col-span-3 space-y-6">
            <a href="/" class="flex items-center gap-2 group">
              <img src="/favicon.svg" alt="RentKos" class="w-8 h-8 grayscale group-hover:grayscale-0 transition-all" />
              <span class="font-display font-black text-2xl tracking-tighter">
                 RENT<span class="text-primary">KOS</span>
              </span>
            </a>
            <p class="text-sm text-muted-foreground font-medium leading-relaxed max-w-sm">
              The definitive protocol for modern kost management. Scale your property flow with intelligent systems and robust infrastructure.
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
            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground">System</h4>
            <ul class="space-y-2.5">
              <li><a href="#features" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Features <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
              <li><a href="#intelligence" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Intelligence <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
              <li><a href="#" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Pricing <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
            </ul>
          </div>

          <div class="space-y-5">
            <h4 class="text-[10px] font-black uppercase tracking-[0.2em] text-foreground">Organization</h4>
            <ul class="space-y-2.5">
              <li><a href="#" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">About Us <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
              <li><a href="#" class="text-xs font-medium text-muted-foreground hover:text-primary transition-colors flex items-center gap-1.5 group">Careers <svg class="w-2.5 h-2.5 opacity-0 -translate-y-0.5 translate-x-0.5 group-hover:opacity-100 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></a></li>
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

        <div class="mt-16 pt-8 border-t border-foreground/5 flex flex-col md:flex-row justify-between items-center gap-6">
          <p class="text-[10px] font-black uppercase tracking-[0.3em] text-muted-foreground/40">
            &copy; {{ date('Y') }} RENTKOS. Engineered by Intelligence. All sessions recorded.
          </p>
          <div class="flex gap-8 text-[10px] font-black uppercase tracking-[0.1em] text-muted-foreground/20">
             <div class="flex items-center gap-2">
                <div class="w-1 h-1 rounded-full bg-green-500 animate-pulse"></div>
                <span>V1.0.0-STABLE</span>
             </div>
             <span>ID-JKT-ACTIVE</span>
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
            duration: 800, // Values from 0 to 3000, with step 50ms
            easing: 'ease-out-cubic', // Default easing for AOS animations
            once: false, // Whether animation should happen only once - while scrolling down
            mirror: true, // Whether elements should animate out while scrolling past them
        });
    </script>
</body>
</html>
