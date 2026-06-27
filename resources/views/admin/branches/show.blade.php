<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('branches.index') }}" class="p-2 rounded-xl bg-white dark:bg-neutral-800 text-neutral-500 hover:text-primary transition-colors border border-neutral-200 dark:border-neutral-700 shadow-sm">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="font-display text-3xl font-bold text-neutral-900 dark:text-neutral-100 leading-tight">
                        Detail Cabang: {{ $branch->name }}
                    </h2>
                    <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                        Informasi lengkap mengenai properti dan tarif dasar.
                    </p>
                </div>
            </div>
            
            <a href="{{ route('rooms.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-white dark:bg-neutral-800 px-6 py-3 text-sm font-semibold text-neutral-700 dark:text-neutral-300 shadow-sm border border-neutral-200 dark:border-neutral-700 transition-all hover:bg-neutral-50 dark:hover:bg-neutral-700">
                Lihat Kamar di Cabang Ini
                <svg class="w-4 h-4 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Info Utama -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-8 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 relative overflow-hidden">
                        
                        <div class="absolute -right-20 -top-20 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>

                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-16 h-16 rounded-2xl bg-primary/10 text-primary flex items-center justify-center shadow-inner shrink-0">
                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-2xl font-display font-bold text-neutral-900 dark:text-white">{{ $branch->name }}</h3>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-500/20 dark:text-green-400">
                                        Properti Aktif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <p class="text-sm font-semibold text-neutral-400 uppercase tracking-wider mb-2">Alamat Lengkap</p>
                                <div class="flex items-start gap-3 text-neutral-700 dark:text-neutral-300">
                                    <svg class="w-5 h-5 shrink-0 text-primary mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <p class="leading-relaxed">{{ $branch->address }}</p>
                                </div>
                            </div>
                            
                            <div class="space-y-6">
                                <div>
                                    <p class="text-sm font-semibold text-neutral-400 uppercase tracking-wider mb-2">Manajer Pengelola</p>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-neutral-100 dark:bg-neutral-700 flex items-center justify-center text-neutral-500 font-bold">
                                            {{ substr($branch->manager_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-base font-medium text-neutral-900 dark:text-white">{{ $branch->manager_name }}</p>
                                            <p class="text-sm text-neutral-500">{{ $branch->phone }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>

                <!-- Info Tarif -->
                <div class="space-y-6">
                    <div class="bg-primary text-white rounded-[2rem] p-8 shadow-xl shadow-primary/20 relative overflow-hidden">
                        <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/20 rounded-full blur-2xl"></div>
                        
                        <h3 class="text-lg font-bold mb-6 relative z-10 flex items-center gap-2">
                            <svg class="w-5 h-5 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            Konfigurasi Tarif Dasar
                        </h3>
                        
                        <div class="space-y-6 relative z-10">
                            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10">
                                <p class="text-sm font-medium text-white/70 mb-1 uppercase tracking-wider">Tarif Listrik (Bulanan)</p>
                                <p class="text-2xl font-display font-bold">
                                    Rp {{ number_format($branch->electricity_rate, 0, ',', '.') }}
                                </p>
                            </div>
                            
                            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-5 border border-white/10">
                                <p class="text-sm font-medium text-white/70 mb-1 uppercase tracking-wider">Tarif Air (Bulanan)</p>
                                <p class="text-2xl font-display font-bold">
                                    Rp {{ number_format($branch->water_rate, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-lg shadow-neutral-200/40 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50">
                        <h4 class="font-bold text-neutral-900 dark:text-white mb-4">Statistik Cabang</h4>
                        <div class="flex items-center justify-between p-4 bg-neutral-50 dark:bg-neutral-900 rounded-xl">
                            <span class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Total Kamar</span>
                            <span class="text-xl font-bold text-primary">{{ $branch->rooms_count ?? $branch->rooms()->count() }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
