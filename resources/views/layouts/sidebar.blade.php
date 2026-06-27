<div x-data="{ 
    mobileOpen: false, 
    desktopOpen: false,
    activeTab: 'dashboard',
    isUserMenuOpen: false,
    theme: localStorage.getItem('theme') || 'light',
    toggleTheme() {
        this.theme = this.theme === 'light' ? 'dark' : 'light';
        localStorage.setItem('theme', this.theme);
        if (this.theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }
}" class="flex h-screen w-full bg-gray-50 dark:bg-black overflow-hidden transition-colors duration-300">

    <!-- Mobile Overlay -->
    <div x-show="mobileOpen" @click="mobileOpen = false" x-transition.opacity class="fixed inset-0 z-[100] bg-black/50 md:hidden" style="display: none;"></div>

    <!-- Mobile Sidebar -->
    <aside 
        :class="mobileOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-[110] w-64 bg-white dark:bg-black border-r border-neutral-200 dark:border-white/5 p-4 md:hidden transition-transform duration-300 ease-in-out"
    >
        <div class="flex flex-col h-full">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-2">
                    <img src="/favicon.svg" alt="Logo" class="w-8 h-8 rounded-lg" />
                    <span class="font-bold text-lg text-neutral-700 dark:text-neutral-200">NINEVENTORY</span>
                </div>
                <button @click="mobileOpen = false" class="text-neutral-500">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            
            <nav class="flex-1 space-y-1">
                @if(Auth::user()->role === 'ADMIN')
                    <a href="#" @click.prevent="activeTab = 'dashboard'; mobileOpen = false" :class="activeTab === 'dashboard' ? 'bg-neutral-100 dark:bg-neutral-900' : 'hover:bg-neutral-100 dark:hover:bg-neutral-800'" class="flex items-center gap-3 p-2 rounded-lg transition-colors">
                        <svg class="w-5 h-5 text-neutral-700 dark:text-neutral-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                        <span class="text-neutral-700 dark:text-neutral-200 text-sm font-medium">Dashboard</span>
                    </a>
                    <div class="h-px bg-neutral-200 dark:bg-neutral-700 my-1 mx-2"></div>
                    <a href="#" @click.prevent="activeTab = 'rooms'; mobileOpen = false" :class="activeTab === 'rooms' ? 'bg-neutral-100 dark:bg-neutral-900' : 'hover:bg-neutral-100 dark:hover:bg-neutral-800'" class="flex items-center gap-3 p-2 rounded-lg transition-colors">
                        <svg class="w-5 h-5 text-neutral-700 dark:text-neutral-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        <span class="text-neutral-700 dark:text-neutral-200 text-sm font-medium">Manage Properties</span>
                    </a>
                    <a href="#" @click.prevent="activeTab = 'tenants'; mobileOpen = false" :class="activeTab === 'tenants' ? 'bg-neutral-100 dark:bg-neutral-900' : 'hover:bg-neutral-100 dark:hover:bg-neutral-800'" class="flex items-center gap-3 p-2 rounded-lg transition-colors">
                        <svg class="w-5 h-5 text-neutral-700 dark:text-neutral-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span class="text-neutral-700 dark:text-neutral-200 text-sm font-medium">Tenant Registry</span>
                    </a>
                    <a href="#" @click.prevent="activeTab = 'bookings'; mobileOpen = false" :class="activeTab === 'bookings' ? 'bg-neutral-100 dark:bg-neutral-900' : 'hover:bg-neutral-100 dark:hover:bg-neutral-800'" class="flex items-center gap-3 p-2 rounded-lg transition-colors">
                        <svg class="w-5 h-5 text-neutral-700 dark:text-neutral-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <span class="text-neutral-700 dark:text-neutral-200 text-sm font-medium">Lease Agreements</span>
                    </a>
                    <a href="#" @click.prevent="activeTab = 'finance'; mobileOpen = false" :class="activeTab === 'finance' ? 'bg-neutral-100 dark:bg-neutral-900' : 'hover:bg-neutral-100 dark:hover:bg-neutral-800'" class="flex items-center gap-3 p-2 rounded-lg transition-colors">
                        <svg class="w-5 h-5 text-neutral-700 dark:text-neutral-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
                        <span class="text-neutral-700 dark:text-neutral-200 text-sm font-medium">Financial Analytics</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 p-2 rounded-lg transition-colors {{ request()->routeIs('dashboard') ? 'bg-neutral-100 dark:bg-neutral-900' : 'hover:bg-neutral-100 dark:hover:bg-neutral-800' }}">
                        <svg class="w-5 h-5 text-neutral-700 dark:text-neutral-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                        <span class="text-neutral-700 dark:text-neutral-200 text-sm font-medium">Dashboard Kamar</span>
                    </a>
                    <a href="{{ route('under-development', ['feature' => 'Katalog Kamar']) }}" class="flex items-center gap-3 p-2 rounded-lg transition-colors hover:bg-neutral-100 dark:hover:bg-neutral-800">
                        <svg class="w-5 h-5 text-neutral-700 dark:text-neutral-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <span class="text-neutral-700 dark:text-neutral-200 text-sm font-medium">Katalog Kamar</span>
                    </a>
                    <a href="{{ route('under-development', ['feature' => 'Tagihan Saya']) }}" class="flex items-center gap-3 p-2 rounded-lg transition-colors hover:bg-neutral-100 dark:hover:bg-neutral-800">
                        <svg class="w-5 h-5 text-neutral-700 dark:text-neutral-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <span class="text-neutral-700 dark:text-neutral-200 text-sm font-medium">Tagihan Saya</span>
                    </a>
                    <a href="{{ route('under-development', ['feature' => 'Log Keluhan']) }}" class="flex items-center gap-3 p-2 rounded-lg transition-colors hover:bg-neutral-100 dark:hover:bg-neutral-800">
                        <svg class="w-5 h-5 text-neutral-700 dark:text-neutral-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                        <span class="text-neutral-700 dark:text-neutral-200 text-sm font-medium">Log Keluhan</span>
                    </a>
                @endif
            </nav>

            <div class="mt-auto pt-3 border-t border-neutral-200 dark:border-white/5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 p-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 text-red-600 transition-colors">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        <span class="text-sm font-medium">Log out</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Desktop Sidebar (Hover to Expand) -->
    <aside 
        @mouseenter="desktopOpen = true" 
        @mouseleave="desktopOpen = false"
        :class="desktopOpen ? 'w-[280px]' : 'w-[68px]'"
        class="hidden md:flex flex-col bg-neutral-100 dark:bg-black border-r border-neutral-200 dark:border-white/10 h-screen sticky top-0 flex-shrink-0 transition-all duration-300 ease-in-out relative z-40 overflow-hidden"
    >
        <div class="flex flex-col h-full p-3 overflow-hidden">
            <div class="flex items-center gap-3 h-10 mb-6 flex-shrink-0 relative z-20 px-1">
                <img src="/favicon.svg" alt="Logo" class="w-8 h-8 rounded-lg flex-shrink-0" />
                <span x-show="desktopOpen" x-transition.opacity.duration.300ms class="font-semibold text-neutral-800 dark:text-neutral-100 whitespace-nowrap text-base tracking-tight" style="display: none;">
                    NINEVENTORY
                </span>
            </div>

            <nav class="flex-1 flex flex-col gap-1 overflow-hidden">
                @if(Auth::user()->role === 'ADMIN')
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('dashboard') ? 'bg-neutral-200 dark:bg-neutral-700' : 'hover:bg-neutral-200 dark:hover:bg-neutral-700/50' }}">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Dashboard</span>
                    </a>
                    <div class="h-px bg-neutral-200 dark:bg-neutral-700 my-2 mx-1"></div>
                    <a href="{{ route('branches.index') }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('branches.*') ? 'bg-neutral-200 dark:bg-neutral-700' : 'hover:bg-neutral-200 dark:hover:bg-neutral-700/50' }}">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Cabang Kos</span>
                    </a>
                    <a href="{{ route('rooms.index') }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('rooms.*') ? 'bg-neutral-200 dark:bg-neutral-700' : 'hover:bg-neutral-200 dark:hover:bg-neutral-700/50' }}">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Kamar Kos</span>
                    </a>
                    <a href="{{ route('users.index') }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('users.*') ? 'bg-neutral-200 dark:bg-neutral-700' : 'hover:bg-neutral-200 dark:hover:bg-neutral-700/50' }}">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Penghuni Aktif</span>
                    </a>
                    <a href="{{ route('invoices.index') }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('invoices.*') ? 'bg-neutral-200 dark:bg-neutral-700' : 'hover:bg-neutral-200 dark:hover:bg-neutral-700/50' }}">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Tagihan & Bayar</span>
                    </a>
                    <a href="{{ route('expenses.index') }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('expenses.*') ? 'bg-neutral-200 dark:bg-neutral-700' : 'hover:bg-neutral-200 dark:hover:bg-neutral-700/50' }}">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Pengeluaran</span>
                    </a>
                    <a href="{{ route('complaints.index') }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('complaints.*') ? 'bg-neutral-200 dark:bg-neutral-700' : 'hover:bg-neutral-200 dark:hover:bg-neutral-700/50' }}">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Log Keluhan</span>
                    </a>
                    <div class="mt-4 mb-2">
                        <span :class="desktopOpen ? 'opacity-100' : 'opacity-0 hidden'" class="px-3 text-[10px] font-black uppercase tracking-widest text-neutral-400">Laporan</span>
                    </div>
                    <a href="{{ route('reports.index') }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('reports.*') ? 'bg-neutral-200 dark:bg-neutral-700' : 'hover:bg-neutral-200 dark:hover:bg-neutral-700/50' }}">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Keuangan & Laporan</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden {{ request()->routeIs('dashboard') ? 'bg-neutral-200 dark:bg-neutral-700' : 'hover:bg-neutral-200 dark:hover:bg-neutral-700/50' }}">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Dashboard Kamar</span>
                    </a>
                    <a href="{{ route('under-development', ['feature' => 'Katalog Kamar']) }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden hover:bg-neutral-200 dark:hover:bg-neutral-700/50">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Katalog Kamar</span>
                    </a>
                    <a href="{{ route('under-development', ['feature' => 'Tagihan Saya']) }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden hover:bg-neutral-200 dark:hover:bg-neutral-700/50">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Tagihan Saya</span>
                    </a>
                    <a href="{{ route('under-development', ['feature' => 'Log Keluhan']) }}" class="flex items-center gap-3 group/sidebar p-2 rounded-lg transition-colors whitespace-nowrap overflow-hidden hover:bg-neutral-200 dark:hover:bg-neutral-700/50">
                        <svg class="text-neutral-700 dark:text-neutral-200 h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                        <span :class="desktopOpen ? 'opacity-100 translate-x-1' : 'opacity-0 translate-x-0'" class="text-neutral-700 dark:text-neutral-200 text-sm font-medium transition-all duration-150">Log Keluhan</span>
                    </a>
                @endif
            </nav>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden relative">
        
        <!-- Mobile Header -->
        <div class="md:hidden h-16 bg-white dark:bg-black border-b border-neutral-200 dark:border-white/5 w-full flex items-center justify-between px-4 sticky top-0 z-30 shrink-0">
            <div class="flex items-center gap-2">
                <img src="/favicon.svg" alt="Logo" class="w-8 h-8 rounded-lg flex-shrink-0" />
                <span class="font-bold text-lg text-neutral-700 dark:text-neutral-200">NINEVENTORY</span>
            </div>
            <button @click="mobileOpen = true" class="text-neutral-500">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </button>
        </div>

        <!-- Desktop Header -->
        <header class="hidden md:flex sticky top-0 h-20 items-center justify-between px-8 bg-white/70 dark:bg-black/70 backdrop-blur-xl border-b border-gray-100 dark:border-white/10 z-[30] transition-all duration-300 shrink-0">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-black font-display uppercase tracking-tighter text-gray-900 dark:text-white">
                    System <span class="text-primary">Dashboard</span>
                </h1>
            </div>

            <div class="flex items-center gap-6">
                <!-- Theme Toggle -->
                <button @click="toggleTheme()" class="p-3 rounded-2xl text-gray-400 hover:text-primary hover:bg-orange-50 dark:hover:bg-orange-950/30 transition-all relative border border-transparent hover:border-orange-200 dark:hover:border-orange-800">
                    <svg x-show="theme === 'light'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <svg x-show="theme === 'dark'" style="display: none;" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                </button>

                <!-- Notifications -->
                <button class="p-3 rounded-2xl text-gray-400 hover:text-primary hover:bg-orange-50 dark:hover:bg-orange-950/30 transition-all border border-transparent hover:border-orange-200 dark:hover:border-orange-800 relative">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                    <span class="absolute top-3 right-3 w-2 h-2 bg-primary rounded-full border-2 border-white dark:border-black"></span>
                </button>

                <div class="h-8 w-px bg-gray-100 dark:bg-neutral-800 mx-2"></div>

                <!-- User Menu -->
                <div class="relative">
                    <button @click="isUserMenuOpen = !isUserMenuOpen" @click.away="isUserMenuOpen = false" class="flex items-center gap-3 group focus:outline-none">
                        <div class="flex-col text-right hidden md:flex">
                            <p class="text-sm font-black text-gray-900 dark:text-white uppercase tracking-tighter leading-none mb-1 group-hover:text-primary transition-colors">
                                {{ Auth::user()->name }}
                            </p>
                            <span class="text-[9px] font-black uppercase tracking-widest px-2 py-0.5 border border-orange-200 dark:border-orange-800 text-primary dark:text-orange-500 rounded-full">
                                @if(Auth::user()->role === 'ADMIN') Administrator @else Staff Member @endif
                            </span>
                        </div>
                        <div class="h-12 w-12 rounded-[1rem] bg-gradient-to-br from-orange-500 to-red-600 flex items-center justify-center text-white text-lg font-black shadow-lg shadow-primary/20 group-hover:scale-105 transition-transform duration-300">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <svg :class="isUserMenuOpen ? 'rotate-180' : ''" class="w-4 h-4 text-gray-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>

                    <!-- Dropdown -->
                    <div x-show="isUserMenuOpen" x-transition style="display: none;" class="absolute right-0 mt-4 w-64 bg-white dark:bg-neutral-950 rounded-[1.5rem] shadow-2xl border border-gray-100 dark:border-white/5 py-3 z-50 overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-50 dark:border-white/5 mb-2">
                            <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Current Session</p>
                            <p class="text-sm font-black text-gray-900 dark:text-white truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="w-full px-5 py-3 text-left text-sm font-bold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition-colors group">
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-primary transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            Account Settings
                        </a>
                        <div class="h-px bg-gray-50 dark:bg-gray-800 my-2"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full px-5 py-3 text-left text-sm font-black text-red-600 hover:bg-red-50 dark:hover:bg-red-950/30 flex items-center gap-3 transition-colors uppercase tracking-widest">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                Log out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Scrollable Main Content -->
        <main class="flex-1 overflow-y-auto p-4 md:p-8 lg:p-10 scroll-smooth">
            @if (isset($header))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
                    {{ $header }}
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
