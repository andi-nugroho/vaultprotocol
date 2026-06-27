<!-- Welcome Banner (Shows on Dashboard Tab) -->
<div x-show="activeTab === 'dashboard'" x-transition.opacity.duration.300ms class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-[#FF6626] to-red-600 text-white shadow-2xl shadow-orange-500/30 p-10 md:p-14">
    <div class="relative z-20 space-y-4">
        <span class="inline-block bg-white/20 text-white border border-white/10 font-black tracking-widest text-[10px] uppercase px-3 py-1 rounded-full">Identity Verified</span>
        <div class="space-y-1">
            <p class="text-orange-100 font-bold text-lg uppercase tracking-widest opacity-80">Welcome back,</p>
            <h2 class="text-5xl font-black font-display tracking-tighter uppercase">{{ Auth::user()->name }}!</h2>
        </div>
        <p class="text-white/70 max-w-xl font-medium text-lg leading-relaxed">
            All rooms are tracked. Your current rentals are active and verified in the system.
        </p>
    </div>
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-white/10 to-transparent pointer-events-none"></div>
    <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
</div>

<!-- 1. MY RENTALS / DASHBOARD TAB -->
<div x-show="activeTab === 'dashboard'" x-transition.opacity.duration.300ms class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        <!-- My Active Rentals -->
        @if($myRentals->count() > 0)
        <div class="bg-white dark:bg-neutral-950 rounded-[2.5rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-gray-200/50 overflow-hidden">
            <div class="p-8 border-b border-gray-100 dark:border-white/5 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                    <h3 class="text-sm font-black font-display uppercase tracking-widest text-gray-400">Your Current Rentals</h3>
                </div>
                <span class="bg-orange-50 text-orange-600 border border-orange-100 font-black tracking-widest text-[9px] uppercase px-2 py-1 rounded-full">Status Checked</span>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-700">
                @foreach($myRentals as $rental)
                    <div class="p-8 flex items-center justify-between group hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <div class="space-y-2">
                            <div class="font-black text-gray-900 dark:text-white text-lg tracking-tight uppercase group-hover:text-orange-600 transition-colors">
                                Room {{ $rental->room->room_number }}
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <span class="text-[10px] font-bold text-gray-500 bg-gray-100 dark:bg-gray-950 px-2 py-1 rounded-lg border border-gray-200 dark:border-white/10">
                                    {{ $rental->room->type }}
                                </span>
                                <span class="text-[10px] font-bold text-gray-500 bg-gray-100 dark:bg-gray-950 px-2 py-1 rounded-lg border border-gray-200 dark:border-white/10">
                                    Rp {{ number_format($rental->room->price_per_month, 0, ',', '.') }} / month
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-3 text-right">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Due: {{ \Carbon\Carbon::parse($rental->due_date)->format('d M Y') }}</span>
                            <span class="text-[10px] font-black text-red-500 uppercase tracking-widest">{{ \Carbon\Carbon::parse($rental->due_date)->diffInDays(now()) }} Days Left</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="bg-white dark:bg-neutral-950 rounded-[2.5rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-gray-200/50 p-14 text-center">
            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">You do not have any active rentals.</p>
            <button @click="activeTab = 'rooms'" class="mt-4 bg-orange-50 text-orange-600 hover:bg-orange-100 font-black text-[10px] uppercase tracking-widest px-4 py-2 rounded-lg transition-colors">Browse Rooms</button>
        </div>
        @endif
    </div>
    
    <div class="space-y-8">
         <!-- My Pending Bookings -->
         <div class="bg-white dark:bg-neutral-950 rounded-[2.5rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-gray-200/50 overflow-hidden">
            <div class="p-8 border-b border-gray-100 dark:border-white/5 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                    <h3 class="text-sm font-black font-display uppercase tracking-widest text-gray-400">My Bookings</h3>
                </div>
            </div>
            <div class="divide-y divide-gray-50 dark:divide-gray-700">
                @forelse($myBookings as $booking)
                    <div class="p-6 flex items-center justify-between group hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                        <div class="flex flex-col gap-1">
                            <div class="font-black text-gray-900 dark:text-white text-md group-hover:text-orange-600 transition-colors uppercase">Room {{ $booking->room->room_number }}</div>
                            <div class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Starts: {{ \Carbon\Carbon::parse($booking->start_date)->format('d M') }}</div>
                        </div>
                        <div class="text-right">
                            @php
                                $statusClass = 'bg-gray-50 text-gray-400 border-gray-100';
                                if($booking->status === 'APPROVED') $statusClass = 'bg-green-50 text-green-600 border-green-100';
                                elseif($booking->status === 'PENDING') $statusClass = 'bg-orange-50 text-orange-600 border-orange-100';
                                elseif($booking->status === 'REJECTED') $statusClass = 'bg-red-50 text-red-600 border-red-100';
                            @endphp
                            <span class="{{ $statusClass }} inline-block font-black text-[9px] uppercase tracking-widest shadow-sm border px-2 py-1 rounded-md">
                                {{ $booking->status }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center">
                        <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">No bookings made</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
