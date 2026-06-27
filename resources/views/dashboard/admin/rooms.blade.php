<!-- 2. MANAGE ROOMS TAB -->
<div x-show="activeTab === 'rooms'" x-transition.opacity.duration.300ms class="space-y-6" style="display: none;">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="space-y-1">
          <h1 class="text-3xl font-black font-heading tracking-tight text-gray-900 dark:text-white">Manage Rooms</h1>
          <p class="text-gray-500 dark:text-gray-400 font-medium">Add, update, or remove rooms from the database.</p>
        </div>
        <!-- Toggle Form Button -->
        <button x-data="{ formOpen: false }" @click="activeTab = 'add_room'" class="bg-[#FF6626] hover:bg-[#E55B22] text-white rounded-xl px-6 py-4 font-bold shadow-xl shadow-orange-500/20 transition-all hover:scale-105 active:scale-95 flex items-center gap-2 uppercase tracking-widest text-xs">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg> 
          Add New Room
        </button>
    </div>

    <div class="bg-white dark:bg-neutral-950 rounded-3xl border border-gray-100 dark:border-white/5 overflow-hidden shadow-2xl shadow-gray-200/50">
        <div class="p-6 border-b border-gray-100 dark:border-white/5 flex justify-between items-center">
            <h3 class="text-lg font-black font-heading uppercase tracking-widest text-gray-400">Rooms Master List</h3>
            <span class="bg-orange-50 text-orange-600 border border-orange-100 font-black text-xs px-3 py-1 rounded-full uppercase">{{ $rooms->count() }} TOTAL ROOMS</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 dark:bg-gray-700/50">
                    <tr class="border-b border-gray-100 dark:border-white/5">
                        <th class="px-6 py-4 font-black uppercase tracking-[0.15em] text-[10px] text-gray-400">Room Info</th>
                        <th class="px-6 py-4 font-black uppercase tracking-[0.15em] text-[10px] text-gray-400">Type</th>
                        <th class="px-6 py-4 font-black uppercase tracking-[0.15em] text-[10px] text-gray-400">Price / Month</th>
                        <th class="px-6 py-4 font-black uppercase tracking-[0.15em] text-[10px] text-gray-400">Status</th>
                        <th class="px-6 py-4 font-black uppercase tracking-[0.15em] text-[10px] text-gray-400 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @forelse($rooms as $room)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900 transition-colors group">
                            <td class="px-6 py-5">
                                <div class="font-black text-gray-900 dark:text-white text-lg font-heading">Room {{ $room->room_number }}</div>
                                <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mt-1">{{ $room->facilities ?: 'No facilities listed' }}</div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="px-3 py-1.5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 text-[10px] font-black uppercase tracking-widest border border-gray-200 dark:border-gray-700">
                                    {{ $room->type }}
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <div class="text-lg font-black text-gray-900 dark:text-white">Rp {{ number_format($room->price_per_month, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-5">
                                @php
                                    $statusColor = 'bg-gray-100 text-gray-700';
                                    if($room->status === 'AVAILABLE') $statusColor = 'bg-green-100 text-green-700';
                                    elseif($room->status === 'BOOKED') $statusColor = 'bg-yellow-100 text-yellow-700';
                                    elseif($room->status === 'OCCUPIED') $statusColor = 'bg-red-100 text-red-700';
                                @endphp
                                <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest {{ $statusColor }}">
                                    {{ $room->status }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-right">
                                <div class="flex justify-end gap-2">
                                    <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Delete this room?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-10 w-10 rounded-xl flex items-center justify-center hover:bg-red-50 text-red-500 transition-all">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-20">
                                <div class="flex flex-col items-center gap-2 opacity-30">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                    <p class="font-black uppercase tracking-widest text-sm text-gray-500">Rooms Database is Empty</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ADD ROOM FORM (Hidden by default, opened from Manage Rooms) -->
<div x-show="activeTab === 'add_room'" x-transition.opacity.duration.300ms class="space-y-6" style="display: none;">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="space-y-1">
          <h1 class="text-3xl font-black font-heading tracking-tight text-gray-900 dark:text-white">Add New Room</h1>
          <p class="text-gray-500 dark:text-gray-400 font-medium">Input room details below.</p>
        </div>
        <button @click="activeTab = 'rooms'" class="bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl px-6 py-4 font-bold transition-all uppercase tracking-widest text-xs">
          Back to Rooms
        </button>
    </div>
    
    <div class="bg-white dark:bg-neutral-950 rounded-[2.5rem] p-8 shadow-2xl shadow-gray-200/50 border border-gray-100 dark:border-white/5 max-w-2xl mx-auto mt-10">
        <form action="{{ route('rooms.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Room Number</label>
                <input type="text" name="room_number" required placeholder="e.g. 101" class="w-full bg-gray-50 border-none text-gray-900 font-bold rounded-xl px-4 py-4 focus:ring-2 focus:ring-orange-500/20 transition-all">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Room Type</label>
                    <select name="type" class="w-full bg-gray-50 border-none text-gray-900 font-bold rounded-xl px-4 py-4 focus:ring-2 focus:ring-orange-500/20 transition-all">
                        <option value="STANDARD">Standard</option>
                        <option value="DELUXE">Deluxe</option>
                        <option value="SUITE">Suite</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Monthly Price (Rp)</label>
                    <input type="number" name="price_per_month" required placeholder="e.g. 1500000" class="w-full bg-gray-50 border-none text-gray-900 font-bold rounded-xl px-4 py-4 focus:ring-2 focus:ring-orange-500/20 transition-all">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Facilities</label>
                <input type="text" name="facilities" placeholder="AC, Wifi, Private Bathroom" class="w-full bg-gray-50 border-none text-gray-900 font-bold rounded-xl px-4 py-4 focus:ring-2 focus:ring-orange-500/20 transition-all">
            </div>
            <button type="submit" class="w-full bg-[#FF6626] text-white font-black uppercase tracking-widest text-[12px] py-5 rounded-xl shadow-xl shadow-orange-500/20 hover:scale-[1.02] transition-transform">Save Room to Database</button>
        </form>
    </div>
</div>
