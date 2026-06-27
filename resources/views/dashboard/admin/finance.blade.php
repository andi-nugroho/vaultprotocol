<!-- 5. FINANCE TAB -->
<div x-show="activeTab === 'finance'" x-transition.opacity.duration.300ms class="space-y-10 pb-20" style="display: none;">
    <div class="space-y-1">
      <h1 class="text-3xl font-black font-heading tracking-tight text-gray-900 dark:text-white uppercase transition-colors">Reports & Analytics</h1>
      <p class="text-gray-500 font-medium">Deep dive into financial circulation metrics and operations telemetry.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Most Borrowed Items / Financial Summary -->
        <div class="bg-white dark:bg-neutral-950 rounded-[2.5rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-gray-200/50 p-8 space-y-6">
           <div class="flex items-center justify-between">
              <h3 class="text-sm font-black font-heading uppercase tracking-widest text-gray-400">Monthly Snapshot</h3>
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
           </div>
           <div class="space-y-4">
                <div class="flex justify-between items-center pb-4 border-b border-gray-100 dark:border-white/5">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Gross Income</span>
                    <span class="text-sm font-black font-display text-green-600">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center pb-4 border-b border-gray-100 dark:border-white/5">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Expenses</span>
                    <span class="text-sm font-black font-display text-red-600">Rp {{ number_format($totalExpense, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center pt-2">
                    <span class="text-xs font-bold text-gray-800 dark:text-gray-200 uppercase tracking-widest">Net Profit</span>
                    <span class="text-3xl font-black font-display text-gray-900 dark:text-white">Rp {{ number_format($netIncome, 0, ',', '.') }}</span>
                </div>
           </div>
        </div>

        <!-- Record Expense Form -->
        <div class="bg-red-600 rounded-[2.5rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-red-600/20 p-8 space-y-6 relative overflow-hidden">
           <div class="relative z-10 flex items-center justify-between">
              <h3 class="text-[10px] font-black uppercase tracking-widest text-white/50 leading-none">Record Operational Expense</h3>
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="8" y1="12" x2="16" y2="12"></line></svg>
           </div>
           <form action="{{ route('expenses.store') }}" method="POST" class="relative z-10 space-y-4">
                @csrf
                <div>
                    <input type="text" name="title" required placeholder="Expense Title (e.g. Maintenance, Electricity)" class="w-full bg-white/10 backdrop-blur-md border border-white/20 text-white placeholder-white/50 text-xs font-bold rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="number" name="amount" required placeholder="Amount (Rp)" class="w-full bg-white/10 backdrop-blur-md border border-white/20 text-white placeholder-white/50 text-xs font-bold rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all">
                    <input type="date" name="expense_date" required value="{{ date('Y-m-d') }}" class="w-full bg-white/10 backdrop-blur-md border border-white/20 text-white placeholder-white/50 text-xs font-bold rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all [&::-webkit-calendar-picker-indicator]:invert">
                </div>
                <button type="submit" class="w-full bg-white text-red-600 font-black uppercase tracking-widest text-[10px] py-3 rounded-xl shadow-lg hover:shadow-xl transition-all">Record Transaction</button>
            </form>
           <div class="absolute top-0 right-0 w-20 h-full bg-gradient-to-l from-white/10 to-transparent pointer-events-none"></div>
        </div>
    </div>
</div>
