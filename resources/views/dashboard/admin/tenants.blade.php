<!-- 3. MANAGE TENANTS TAB -->
<div x-show="activeTab === 'tenants'" x-transition.opacity.duration.300ms class="space-y-10 pb-20" style="display: none;">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-1">
          <h1 class="text-3xl font-black font-heading tracking-tight text-gray-900 dark:text-white">Tenant Registry</h1>
          <p class="text-gray-500 font-medium">Management of personnel and operational authorization levels.</p>
        </div>
        <button @click="activeTab = 'add_tenant'" class="h-12 px-6 bg-gray-900 dark:bg-white text-white dark:text-black rounded-2xl shadow-xl transition-all font-black uppercase tracking-widest text-[10px] flex items-center gap-2 hover:scale-105 active:scale-95">
           <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg> 
           Register Tenant
        </button>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white dark:bg-neutral-950 rounded-[2rem] border border-gray-100 dark:border-white/5 p-4 shadow-xl shadow-gray-200/50 flex flex-col md:flex-row gap-4">
        <div class="relative flex-1 group">
           <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 group-focus-within:text-orange-500 transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
           <input type="text" placeholder="Search by name, email, or phone..." class="w-full pl-12 h-12 bg-gray-50 dark:bg-gray-900 border-none rounded-xl font-medium focus:ring-2 focus:ring-orange-500/20 text-gray-900 dark:text-white" />
        </div>
    </div>

    <div class="bg-white dark:bg-neutral-950 rounded-[2.5rem] border border-gray-100 dark:border-white/5 overflow-hidden shadow-2xl shadow-gray-200/50">
        <div class="p-8 border-b border-gray-100 dark:border-white/5 flex justify-between items-center">
            <h3 class="text-sm font-black font-heading uppercase tracking-widest text-gray-400">Personnel Manifest</h3>
            <span class="bg-orange-50 text-orange-600 border border-orange-100 font-black tracking-widest text-[10px] uppercase px-3 py-1 rounded-full">{{ $tenants->count() }} Active Profiles</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 dark:bg-gray-700/50">
                    <tr class="border-b border-gray-100 dark:border-white/5">
                        <th class="px-8 py-5 font-black uppercase tracking-[0.2em] text-[10px] text-gray-400">Tenant Info</th>
                        <th class="px-8 py-5 font-black uppercase tracking-[0.2em] text-[10px] text-gray-400">Comm-Link (Contact)</th>
                        <th class="px-8 py-5 font-black uppercase tracking-[0.2em] text-[10px] text-gray-400">Access Node (Role)</th>
                        <th class="px-8 py-5 font-black uppercase tracking-[0.2em] text-[10px] text-gray-400 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                    @forelse($tenants as $tenant)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-900 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-gray-50 border border-gray-100 flex items-center justify-center font-black text-gray-400 text-xl font-heading uppercase group-hover:bg-white group-hover:shadow-lg transition-all duration-300">
                                        {{ substr($tenant->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-black text-gray-900 dark:text-white group-hover:text-black text-sm uppercase tracking-tighter">{{ $tenant->name }}</div>
                                        <div class="flex items-center gap-1.5 text-[10px] font-black text-gray-400 uppercase tracking-widest mt-1">
                                           Joined {{ $tenant->created_at->format('M Y') }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="space-y-1 text-xs font-bold text-gray-500 dark:text-gray-400">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-orange-500/50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2" ry="2"></rect><path d="Mm22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg> 
                                        {{ $tenant->email }}
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-orange-500/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg> 
                                        {{ $tenant->phone }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="bg-blue-50 text-blue-600 border-blue-100 font-black text-[9px] uppercase tracking-widest px-3 py-1.5 rounded-lg border">TENANT</span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <form action="{{ route('users.destroy', $tenant->id) }}" method="POST" onsubmit="return confirm('Delete this tenant?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl hover:bg-red-50 text-gray-300 hover:text-red-600 transition-all p-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center space-y-4">
                                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto opacity-30">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                </div>
                                <p class="text-gray-400 font-black uppercase tracking-widest text-xs">No personnel records found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ADD TENANT FORM (Hidden by default) -->
<div x-show="activeTab === 'add_tenant'" x-transition.opacity.duration.300ms class="space-y-6" style="display: none;">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="space-y-1">
          <h1 class="text-3xl font-black font-heading tracking-tight text-gray-900 dark:text-white">Register Tenant</h1>
          <p class="text-gray-500 dark:text-gray-400 font-medium">Create a new operative account.</p>
        </div>
        <button @click="activeTab = 'tenants'" class="bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl px-6 py-4 font-bold transition-all uppercase tracking-widest text-xs">
          Back to Registry
        </button>
    </div>
    
    <div class="bg-white dark:bg-neutral-950 rounded-[2.5rem] p-8 shadow-2xl shadow-gray-200/50 border border-gray-100 dark:border-white/5 max-w-2xl mx-auto mt-10">
        <form action="{{ route('users.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Full Name</label>
                <input type="text" name="name" required placeholder="e.g. John Doe" class="w-full bg-gray-50 border-none text-gray-900 font-bold rounded-xl px-4 py-4 focus:ring-2 focus:ring-blue-500/20 transition-all">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Email Address</label>
                    <input type="email" name="email" required placeholder="john@example.com" class="w-full bg-gray-50 border-none text-gray-900 font-bold rounded-xl px-4 py-4 focus:ring-2 focus:ring-blue-500/20 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Phone Number</label>
                    <input type="text" name="phone" required placeholder="0812..." class="w-full bg-gray-50 border-none text-gray-900 font-bold rounded-xl px-4 py-4 focus:ring-2 focus:ring-blue-500/20 transition-all">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full bg-gray-50 border-none text-gray-900 font-bold rounded-xl px-4 py-4 focus:ring-2 focus:ring-blue-500/20 transition-all">
            </div>
            <button type="submit" class="w-full bg-gray-900 text-white font-black uppercase tracking-widest text-[12px] py-5 rounded-xl shadow-xl hover:scale-[1.02] transition-transform">Create Account</button>
        </form>
    </div>
</div>
