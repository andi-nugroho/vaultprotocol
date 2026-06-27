<!-- 2. BROWSE ROOMS TAB -->
<div x-show="activeTab === 'rooms'" x-transition.opacity.duration.300ms class="grid grid-cols-1 lg:grid-cols-3 gap-8" style="display: none;">
    <div class="lg:col-span-2 space-y-8">
        <!-- Available Rooms List -->
        <div class="bg-white dark:bg-neutral-950 rounded-[2.5rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-gray-200/50 overflow-hidden">
            <div class="p-8 border-b border-gray-100 dark:border-white/5 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                    <h3 class="text-sm font-black font-display uppercase tracking-widest text-gray-400">Available Rooms Catalog</h3>
                </div>
            </div>
            <div class="p-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @forelse($rooms as $room)
                        <div class="bg-gray-50 dark:bg-neutral-900 border border-gray-200 dark:border-white/5 rounded-[2rem] p-6 space-y-4 shadow-sm hover:shadow-lg hover:border-orange-500/20 transition-all">
                            <div class="flex items-center justify-between">
                                <div class="font-black text-xl text-gray-900 dark:text-white font-display uppercase">Room {{ $room->room_number }}</div>
                                <div class="text-[10px] font-black bg-white dark:bg-black text-red-600 border border-gray-100 dark:border-white/5 px-2 py-1 rounded-lg shadow-sm">{{ $room->type }}</div>
                            </div>
                            <div class="text-gray-500 dark:text-gray-400 font-bold text-[10px] uppercase tracking-widest">Rp {{ number_format($room->price_per_month, 0, ',', '.') }} / month</div>
                            
                            <form action="{{ route('bookings.store') }}" method="POST" class="pt-4 border-t border-gray-200 dark:border-white/5 flex flex-col gap-3">
                                @csrf
                                <input type="hidden" name="room_id" value="{{ $room->id }}">
                                <div>
                                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1">Start Date</label>
                                    <input type="date" name="start_date" required class="w-full bg-white dark:bg-black border border-gray-200 dark:border-white/10 text-gray-900 dark:text-white text-[11px] font-bold rounded-lg px-3 py-2 focus:outline-none focus:border-orange-500 transition-colors">
                                </div>
                                <button type="submit" class="w-full bg-gray-900 dark:bg-white text-white dark:text-gray-900 hover:bg-orange-600 dark:hover:bg-orange-500 font-black uppercase tracking-widest text-[10px] py-2.5 rounded-lg transition-colors mt-2">Book Now</button>
                            </form>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">No rooms are currently available</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-8">
         <!-- Room Health Status -->
         <div class="bg-red-600 rounded-[2.5rem] p-8 shadow-2xl shadow-red-600/20 space-y-6 relative overflow-hidden">
            <div class="relative z-10 flex items-center justify-between">
                <h3 class="text-[10px] font-black uppercase tracking-widest text-white/50 leading-none">Catalog Notice</h3>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            </div>
            <div class="relative z-10 space-y-4">
                <p class="text-[10px] font-medium text-white uppercase leading-relaxed tracking-widest">
                    We currently have {{ $rooms->count() }} rooms available. Availability changes rapidly. Submit your booking request to secure a spot before they are gone.
                </p>
            </div>
            <div class="absolute top-0 right-0 w-20 h-full bg-gradient-to-l from-white/10 to-transparent pointer-events-none"></div>
        </div>
    </div>
</div>
