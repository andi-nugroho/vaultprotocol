<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold text-neutral-900 dark:text-neutral-100 leading-tight">
                    {{ __('Log Keluhan Penghuni') }}
                </h2>
                <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                    Tanggapi dan lacak penyelesaian masalah perbaikan dari penyewa kos.
                </p>
            </div>
            
            <button class="inline-flex items-center justify-center rounded-2xl bg-neutral-900 dark:bg-white px-6 py-3 text-sm font-semibold text-white dark:text-neutral-900 shadow-lg transition-transform hover:-translate-y-1">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Filter Cepat
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Panel: Ticket List -->
                <div class="lg:col-span-2 space-y-4">
                    @forelse($complaints as $complaint)
                        <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-lg shadow-neutral-200/40 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 hover:border-primary-orange/30 transition-colors group cursor-pointer relative overflow-hidden">
                            
                            <!-- Status Indicator Line -->
                            <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $complaint->status === 'OPEN' ? 'bg-red-500' : ($complaint->status === 'IN_PROGRESS' ? 'bg-amber-500' : 'bg-green-500') }}"></div>
                            
                            <div class="flex justify-between items-start pl-4">
                                <div>
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="text-xs font-bold font-mono text-neutral-400">#TKT-{{ str_pad($complaint->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        @if($complaint->status === 'OPEN')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400">Menunggu Respon</span>
                                        @elseif($complaint->status === 'IN_PROGRESS')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400">Sedang Dikerjakan</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400">Selesai</span>
                                        @endif
                                        <span class="text-xs text-neutral-400 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            {{ $complaint->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <h3 class="text-xl font-bold text-neutral-900 dark:text-white mb-1 group-hover:text-primary-orange transition-colors">{{ $complaint->subject }}</h3>
                                    <p class="text-sm text-neutral-500 dark:text-neutral-400 line-clamp-2 leading-relaxed">
                                        {{ $complaint->description }}
                                    </p>
                                    
                                    <div class="mt-4 flex items-center gap-4">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-neutral-200 dark:bg-neutral-700 flex items-center justify-center text-[10px] font-bold text-neutral-600 dark:text-neutral-300">
                                                {{ substr($complaint->user->name ?? '?', 0, 1) }}
                                            </div>
                                            <span class="text-sm font-medium text-neutral-700 dark:text-neutral-300">{{ $complaint->user->name ?? 'Unknown User' }}</span>
                                        </div>
                                        <div class="w-1 h-1 rounded-full bg-neutral-300 dark:bg-neutral-600"></div>
                                        <div class="text-sm text-neutral-500 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                            </svg>
                                            Kamar {{ $complaint->room->room_number ?? '?' }}
                                            @if($complaint->room && $complaint->room->branch)
                                                ({{ $complaint->room->branch->name }})
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                @if($complaint->photo)
                                    <div class="ml-4 shrink-0 w-24 h-24 bg-neutral-100 dark:bg-neutral-700 rounded-xl overflow-hidden shadow-sm">
                                        <img src="{{ Storage::url($complaint->photo) }}" alt="Bukti Foto" class="w-full h-full object-cover">
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-12 text-center border border-neutral-100 dark:border-neutral-700/50">
                            <div class="w-20 h-20 bg-green-50 dark:bg-green-900/20 rounded-full flex items-center justify-center mx-auto mb-4 text-green-500">
                                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-neutral-900 dark:text-white mb-1">Semua Terkendali!</h3>
                            <p class="text-neutral-500">Tidak ada keluhan baru dari penghuni kos saat ini.</p>
                        </div>
                    @endforelse
                </div>
                
                <!-- Right Panel: Summary & Quick Actions -->
                <div class="space-y-6">
                    <div class="bg-primary-orange text-white rounded-[2rem] p-6 shadow-xl shadow-primary-orange/20 relative overflow-hidden">
                        <div class="absolute right-0 top-0 w-32 h-32 bg-white/10 rounded-bl-full"></div>
                        <h3 class="text-lg font-bold mb-4 relative z-10">Ringkasan Keluhan</h3>
                        
                        <div class="space-y-4 relative z-10">
                            <div class="flex justify-between items-center bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full bg-red-400"></div>
                                    <span class="font-medium">Menunggu (Open)</span>
                                </div>
                                <span class="text-2xl font-bold">{{ $complaints->where('status', 'OPEN')->count() }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center bg-white/10 rounded-xl p-4 backdrop-blur-sm">
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full bg-amber-400"></div>
                                    <span class="font-medium">Proses Perbaikan</span>
                                </div>
                                <span class="text-2xl font-bold">{{ $complaints->where('status', 'IN_PROGRESS')->count() }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50">
                        <h3 class="font-bold text-neutral-900 dark:text-white mb-4">Butuh Bantuan Teknisi?</h3>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400 mb-6">Hubungi mitra teknisi langganan Anda untuk mempercepat proses perbaikan.</p>
                        
                        <div class="space-y-3">
                            <button class="w-full flex items-center justify-between p-3 rounded-xl border border-neutral-200 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700/50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-sm font-bold text-neutral-900 dark:text-white">Teknisi Listrik</div>
                                        <div class="text-xs text-neutral-500">Pak Yanto</div>
                                    </div>
                                </div>
                                <svg class="w-5 h-5 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </button>
                            
                            <button class="w-full flex items-center justify-between p-3 rounded-xl border border-neutral-200 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700/50 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-cyan-100 text-cyan-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                                        </svg>
                                    </div>
                                    <div class="text-left">
                                        <div class="text-sm font-bold text-neutral-900 dark:text-white">Tukang Ledeng</div>
                                        <div class="text-xs text-neutral-500">Pak Dwi</div>
                                    </div>
                                </div>
                                <svg class="w-5 h-5 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
</x-app-layout>
