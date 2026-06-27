<div x-data="{ isOpen: false, activeTab: 'dashboard' }" class="flex min-h-screen bg-gray-50 dark:bg-gray-950 transition-colors duration-300">
    
    <!-- Mobile Sidebar Overlay -->
    <div x-show="isOpen" @click="isOpen = false" x-transition.opacity class="fixed inset-0 z-[100] bg-black/50 md:hidden"></div>

    <!-- Sidebar -->
    <aside 
        :class="isOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed md:static inset-y-0 left-0 z-[110] w-64 md:w-64 bg-white dark:bg-black border-r border-gray-200 dark:border-white/5 flex flex-col transition-transform duration-300 ease-in-out md:translate-x-0"
    >
        <div class="flex flex-col h-full p-4">
            <!-- Logo -->
            <div class="flex items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <img src="/favicon.svg" alt="Logo" class="w-8 h-8 rounded-lg" />
                    <span class="font-bold text-lg text-gray-900 dark:text-gray-100 tracking-tight">NINEVENTORY</span>
                </div>
                <button @click="isOpen = false" class="md:hidden text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 space-y-1 overflow-y-auto pr-2 scrollbar-hide mt-4">
                @if(Auth::user()->role === 'ADMIN')
                    <a href="#" @click.prevent="activeTab = 'dashboard'; isOpen = false" :class="activeTab === 'dashboard' ? 'bg-gray-100 dark:bg-neutral-900' : 'hover:bg-gray-50 dark:hover:bg-neutral-900/50'" class="flex items-center gap-3 p-3 rounded-xl transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700 dark:text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                        <span class="text-gray-700 dark:text-gray-300 text-sm font-medium">Dashboard</span>
                    </a>
                    
                    <div class="h-px bg-gray-200 dark:bg-gray-800 my-4 mx-2"></div>
                    
                    <a href="#" @click.prevent="activeTab = 'rooms'; isOpen = false" :class="activeTab === 'rooms' ? 'bg-gray-100 dark:bg-neutral-900' : 'hover:bg-gray-50 dark:hover:bg-neutral-900/50'" class="flex items-center gap-3 p-3 rounded-xl transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700 dark:text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        <span class="text-gray-700 dark:text-gray-300 text-sm font-medium">Manage Rooms</span>
                    </a>
                    <a href="#" @click.prevent="activeTab = 'tenants'; isOpen = false" :class="activeTab === 'tenants' ? 'bg-gray-100 dark:bg-neutral-900' : 'hover:bg-gray-50 dark:hover:bg-neutral-900/50'" class="flex items-center gap-3 p-3 rounded-xl transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700 dark:text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span class="text-gray-700 dark:text-gray-300 text-sm font-medium">Manage Tenants</span>
                    </a>
                    <a href="#" @click.prevent="activeTab = 'bookings'; isOpen = false" :class="activeTab === 'bookings' ? 'bg-gray-100 dark:bg-neutral-900' : 'hover:bg-gray-50 dark:hover:bg-neutral-900/50'" class="flex items-center gap-3 p-3 rounded-xl transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700 dark:text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                        <span class="text-gray-700 dark:text-gray-300 text-sm font-medium">Bookings</span>
                    </a>
                    <a href="#" @click.prevent="activeTab = 'finance'; isOpen = false" :class="activeTab === 'finance' ? 'bg-gray-100 dark:bg-neutral-900' : 'hover:bg-gray-50 dark:hover:bg-neutral-900/50'" class="flex items-center gap-3 p-3 rounded-xl transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700 dark:text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
                        <span class="text-gray-700 dark:text-gray-300 text-sm font-medium">Financial Reports</span>
                    </a>
                @else
                    <a href="#" @click.prevent="activeTab = 'dashboard'; isOpen = false" :class="activeTab === 'dashboard' ? 'bg-gray-100 dark:bg-neutral-900' : 'hover:bg-gray-50 dark:hover:bg-neutral-900/50'" class="flex items-center gap-3 p-3 rounded-xl transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700 dark:text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9"></rect><rect x="14" y="3" width="7" height="5"></rect><rect x="14" y="12" width="7" height="9"></rect><rect x="3" y="16" width="7" height="5"></rect></svg>
                        <span class="text-gray-700 dark:text-gray-300 text-sm font-medium">My Rentals</span>
                    </a>
                    <a href="#" @click.prevent="activeTab = 'rooms'; isOpen = false" :class="activeTab === 'rooms' ? 'bg-gray-100 dark:bg-neutral-900' : 'hover:bg-gray-50 dark:hover:bg-neutral-900/50'" class="flex items-center gap-3 p-3 rounded-xl transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-700 dark:text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <span class="text-gray-700 dark:text-gray-300 text-sm font-medium">Browse Rooms</span>
                    </a>
                @endif
            </nav>

            <!-- Logout -->
            <div class="mt-auto pt-4 border-t border-gray-200 dark:border-white/5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-3 p-3 rounded-xl hover:bg-red-50 dark:hover:bg-red-900/20 text-red-600 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                        <span class="text-sm font-medium">Log out</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-h-screen overflow-hidden">
        <!-- Mobile Header Trigger -->
        <header class="md:hidden bg-white dark:bg-black border-b border-gray-200 dark:border-white/5 h-16 flex items-center justify-between px-4 shrink-0">
            <div class="flex items-center gap-2">
                <img src="/favicon.svg" alt="Logo" class="w-8 h-8 rounded-lg" />
                <span class="font-bold text-lg text-gray-900 dark:text-gray-100">NINEVENTORY</span>
            </div>
            <button @click="isOpen = true" class="text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </button>
        </header>

        <!-- Main Scrollable Area -->
        <main class="flex-1 overflow-y-auto p-4 md:p-8 lg:p-10 scroll-smooth">
            {{ $slot }}
        </main>
    </div>
</div>
