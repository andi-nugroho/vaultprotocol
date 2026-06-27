<!-- 4. BOOKINGS TAB -->
<div x-show="activeTab === 'bookings'" x-transition.opacity.duration.300ms class="space-y-10 pb-20" style="display: none;">
    <div class="space-y-1">
      <h1 class="text-3xl font-black font-heading tracking-tight text-gray-900 dark:text-white">Booking Approvals</h1>
      <p class="text-gray-500 font-medium">Process pending requests and review historical asset circulation.</p>
    </div>

    <!-- Pending Requests Grid -->
    <div class="space-y-6">
        <div class="flex items-center gap-3">
           <h3 class="text-lg font-black font-heading uppercase tracking-widest text-gray-400">Pending Requests</h3>
           <span class="bg-orange-50 text-orange-600 border border-orange-100 font-black px-3 py-1 rounded-full text-xs">{{ $pendingBookings->count() }}</span>
        </div>

        @if($pendingBookings->isEmpty())
          <div class="bg-white dark:bg-neutral-950 rounded-3xl p-12 border border-dashed border-gray-200 dark:border-white/5 text-center space-y-3">
             <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto text-green-500/20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M16 12H8"></path></svg>
             <p class="text-gray-400 font-bold uppercase tracking-widest text-sm">All requests processed</p>
          </div>
        @else
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($pendingBookings as $booking)
              <div class="bg-white dark:bg-neutral-950 p-8 rounded-[2rem] border border-gray-100 dark:border-white/5 shadow-2xl shadow-gray-200/50 flex flex-col group hover:border-orange-500/20 transition-all">
                <div class="flex items-start justify-between mb-6">
                   <div class="flex items-center gap-4">
                      <div class="w-12 h-12 rounded-2xl bg-gray-50 dark:bg-gray-800 flex items-center justify-center font-black text-gray-400 text-xl font-heading border border-gray-100 uppercase">
                        {{ substr($booking->user->name, 0, 1) }}
                      </div>
                      <div>
                        <div class="font-black text-gray-900 dark:text-white font-heading text-lg">{{ $booking->user->name }}</div>
                        <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Room {{ $booking->room->room_number }}</div>
                      </div>
                   </div>
                   <span class="bg-amber-50 text-amber-600 border border-amber-100 px-2 py-1 rounded-md font-black text-[10px] uppercase">Awaiting</span>
                </div>

                <div class="space-y-4 flex-1">
                   <div class="flex justify-between items-center text-sm border-b border-gray-50 dark:border-white/5 pb-3">
                      <span class="text-gray-400 font-black uppercase tracking-widest text-[10px]">Start Date</span>
                      <span class="font-black text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</span>
                   </div>
                </div>

                <div class="mt-8 flex gap-3">
                   <form action="{{ route('bookings.approve', $booking->id) }}" method="POST" class="flex-1">
                       @csrf
                       <button type="submit" class="w-full h-10 bg-green-500 hover:bg-green-600 text-white rounded-xl font-bold flex items-center justify-center transition-colors">
                          Approve
                       </button>
                   </form>
                   <form action="{{ route('bookings.reject', $booking->id) }}" method="POST">
                       @csrf
                       <button type="submit" class="h-10 px-4 bg-red-100 hover:bg-red-200 text-red-600 rounded-xl font-bold flex items-center justify-center transition-colors">
                          Reject
                       </button>
                   </form>
                </div>
              </div>
            @endforeach
          </div>
        @endif
    </div>
</div>
