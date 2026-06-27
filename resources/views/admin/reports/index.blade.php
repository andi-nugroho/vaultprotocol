<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold text-neutral-900 dark:text-neutral-100 leading-tight">
                    {{ __('Keuangan & Laporan') }}
                </h2>
                <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                    Analisis performa bisnis, pantau arus kas, dan unduh laporan rekapan Anda.
                </p>
            </div>
            
            <button class="inline-flex items-center justify-center rounded-2xl bg-neutral-900 dark:bg-white px-6 py-3 text-sm font-semibold text-white dark:text-neutral-900 shadow-lg transition-transform hover:-translate-y-1">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Unduh Laporan PDF
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Metric Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Pendapatan -->
                <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 relative overflow-hidden group">
                    <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-green-500/10 rounded-full blur-2xl group-hover:bg-green-500/20 transition-colors"></div>
                    <div class="flex items-center gap-4 mb-4 relative z-10">
                        <div class="w-12 h-12 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-neutral-500">Total Pendapatan</p>
                            <h3 class="text-2xl font-display font-bold text-neutral-900 dark:text-white">
                                Rp {{ number_format($income, 0, ',', '.') }}
                            </h3>
                        </div>
                    </div>
                </div>
                
                <!-- Pengeluaran -->
                <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 relative overflow-hidden group">
                    <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 transition-colors"></div>
                    <div class="flex items-center gap-4 mb-4 relative z-10">
                        <div class="w-12 h-12 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-neutral-500">Total Pengeluaran</p>
                            <h3 class="text-2xl font-display font-bold text-neutral-900 dark:text-white">
                                Rp {{ number_format($expense, 0, ',', '.') }}
                            </h3>
                        </div>
                    </div>
                </div>
                
                <!-- Laba Bersih -->
                <div class="bg-primary-orange text-white rounded-[2rem] p-6 shadow-xl shadow-primary-orange/20 relative overflow-hidden group">
                    <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:bg-white/20 transition-colors"></div>
                    <div class="flex items-center gap-4 mb-4 relative z-10">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm text-white rounded-2xl flex items-center justify-center border border-white/20">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white/80">Laba Bersih</p>
                            <h3 class="text-2xl font-display font-bold text-white">
                                Rp {{ number_format($profit, 0, ',', '.') }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 sm:p-8 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                    <div>
                        <h3 class="text-xl font-display font-bold text-neutral-900 dark:text-white">Arus Kas (6 Bulan Terakhir)</h3>
                        <p class="text-sm text-neutral-500">Perbandingan pemasukan tagihan dan pengeluaran operasional.</p>
                    </div>
                    <select class="block pl-4 pr-10 py-2 border border-neutral-200 dark:border-neutral-700 rounded-xl leading-5 bg-neutral-50 dark:bg-neutral-900 text-neutral-900 dark:text-neutral-100 focus:outline-none focus:ring-1 focus:ring-primary-orange focus:border-primary-orange sm:text-sm appearance-none">
                        <option>Tahun 2026</option>
                        <option>Tahun 2025</option>
                    </select>
                </div>
                
                <!-- Chart Placeholder using CSS Bars for visual simulation -->
                <div class="h-72 w-full flex items-end justify-between gap-2 px-2 border-b border-neutral-200 dark:border-neutral-700 relative">
                    <!-- Y Axis Lines -->
                    <div class="absolute inset-0 flex flex-col justify-between pointer-events-none pb-8">
                        <div class="w-full border-t border-neutral-100 dark:border-neutral-700/50"></div>
                        <div class="w-full border-t border-neutral-100 dark:border-neutral-700/50"></div>
                        <div class="w-full border-t border-neutral-100 dark:border-neutral-700/50"></div>
                        <div class="w-full border-t border-neutral-100 dark:border-neutral-700/50"></div>
                    </div>
                    
                    @foreach($chartData['labels'] as $index => $label)
                    <div class="flex-1 flex flex-col items-center justify-end h-full gap-2 relative z-10 pb-8">
                        <div class="flex items-end justify-center w-full h-full gap-1 sm:gap-2">
                            <!-- Income Bar -->
                            @php 
                                $incVal = $chartData['income'][$index];
                                $expVal = $chartData['expense'][$index];
                                $maxVal = max(1, max($chartData['income']) * 1.2); 
                                $incHeight = ($incVal / $maxVal) * 100;
                                $expHeight = ($expVal / $maxVal) * 100;
                            @endphp
                            
                            <div class="w-full max-w-[2rem] bg-gradient-to-t from-green-500 to-green-400 rounded-t-lg relative group cursor-pointer transition-all hover:brightness-110" style="height: {{ max(5, $incHeight) }}%;">
                                <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-neutral-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-20">
                                    Rp {{ number_format($incVal, 0, ',', '.') }}
                                </div>
                            </div>
                            
                            <!-- Expense Bar -->
                            <div class="w-full max-w-[2rem] bg-gradient-to-t from-red-500 to-red-400 rounded-t-lg relative group cursor-pointer transition-all hover:brightness-110" style="height: {{ max(5, $expHeight) }}%;">
                                <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-neutral-900 text-white text-xs py-1 px-2 rounded opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none whitespace-nowrap z-20">
                                    Rp {{ number_format($expVal, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        
                        <!-- X Axis Label -->
                        <div class="absolute -bottom-6 w-full text-center text-xs font-semibold text-neutral-500">
                            {{ $label }}
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-8 flex items-center justify-center gap-6">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        <span class="text-sm text-neutral-600 dark:text-neutral-400">Pendapatan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-500"></div>
                        <span class="text-sm text-neutral-600 dark:text-neutral-400">Pengeluaran</span>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
