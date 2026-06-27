<!-- Welcome Banner (Shows on Dashboard Tab) -->
<div x-show="activeTab === 'dashboard'" x-transition.opacity.duration.300ms class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-[#FF6626] to-red-600 text-white shadow-2xl shadow-orange-500/30 p-10 md:p-14">
    <div class="relative z-20 space-y-4">
        <span class="inline-block bg-white/20 text-white border border-white/10 font-black tracking-widest text-[10px] uppercase px-3 py-1 rounded-full">Identity Verified</span>
        <div class="space-y-1">
            <p class="text-orange-100 font-bold text-lg uppercase tracking-widest opacity-80">Welcome back,</p>
            <h2 class="text-5xl font-black font-display tracking-tighter uppercase">{{ Auth::user()->name }}!</h2>
        </div>
        <p class="text-white/70 max-w-xl font-medium text-lg leading-relaxed">
            System integrity is stabilized. Ready for room management, financial tracking, and tenant authorizations.
        </p>
    </div>
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-white/10 to-transparent pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
</div>

<!-- 1. DASHBOARD TAB -->
<div x-show="activeTab === 'dashboard'" x-transition.opacity.duration.300ms class="space-y-8">
    <div class="space-y-1 mb-8">
      <h1 class="text-3xl font-black font-heading tracking-tight text-gray-900 dark:text-white">System Overview</h1>
      <p class="text-gray-500 dark:text-gray-400 font-medium">Real-time metrics and operational status.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Stat 1 -->
        <div class="p-8 bg-white dark:bg-neutral-950 rounded-[2.5rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-gray-200/50 hover:border-orange-500/20 transition-all group flex flex-col justify-between">
            <div class="flex justify-between items-start mb-6">
                <div class="p-4 rounded-2xl shadow-lg transition-transform group-hover:scale-110 bg-blue-50 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                </div>
            </div>
            <div>
                <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1">Total Rooms</h4>
                <div class="text-4xl font-black font-display tracking-tighter text-gray-900 dark:text-white group-hover:text-orange-600 transition-colors uppercase">{{ $rooms->count() }}</div>
            </div>
        </div>
        
        <!-- Stat 2 -->
        <div class="p-8 bg-white dark:bg-neutral-950 rounded-[2.5rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-gray-200/50 hover:border-orange-500/20 transition-all group flex flex-col justify-between">
            <div class="flex justify-between items-start mb-6">
                <div class="p-4 rounded-2xl shadow-lg transition-transform group-hover:scale-110 bg-green-50 text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
            </div>
            <div>
                <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1">Total Income</h4>
                <div class="text-3xl font-black font-display tracking-tighter text-gray-900 dark:text-white group-hover:text-orange-600 transition-colors uppercase">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
            </div>
        </div>
        
        <!-- Stat 3 -->
        <div class="p-8 bg-white dark:bg-neutral-950 rounded-[2.5rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-gray-200/50 hover:border-orange-500/20 transition-all group flex flex-col justify-between">
            <div class="flex justify-between items-start mb-6">
                <div class="p-4 rounded-2xl shadow-lg transition-transform group-hover:scale-110 bg-red-50 text-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="8" y1="12" x2="16" y2="12"></line></svg>
                </div>
            </div>
            <div>
                <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1">Total Expense</h4>
                <div class="text-3xl font-black font-display tracking-tighter text-gray-900 dark:text-white group-hover:text-orange-600 transition-colors uppercase">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Stat 4 -->
        <div class="p-8 bg-white dark:bg-neutral-950 rounded-[2.5rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-gray-200/50 hover:border-orange-500/20 transition-all group flex flex-col justify-between">
            <div class="flex justify-between items-start mb-6">
                <div class="p-4 rounded-2xl shadow-lg transition-transform group-hover:scale-110 bg-orange-50 text-orange-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                </div>
            </div>
            <div>
                <h4 class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1">Net Income</h4>
                <div class="text-3xl font-black font-display tracking-tighter text-gray-900 dark:text-white group-hover:text-orange-600 transition-colors uppercase">Rp {{ number_format($netIncome, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</div>
