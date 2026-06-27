<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold text-neutral-900 dark:text-neutral-100 leading-tight">
                    {{ __('Overview') }}
                </h2>
                <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                    Selamat datang kembali, {{ Auth::user()->name }}.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kamar Aktif -->
                <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 flex items-center gap-4 hover-lift">
                    <div class="w-14 h-14 bg-primary-orange/10 text-primary-orange rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-neutral-500 dark:text-neutral-400">Kamar Aktif Anda</p>
                        <h3 class="text-2xl font-display font-bold text-neutral-900 dark:text-white">{{ $myRentals->count() }} Unit</h3>
                    </div>
                </div>

                <!-- Pemesanan Berjalan -->
                <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 flex items-center gap-4 hover-lift">
                    <div class="w-14 h-14 bg-blue-500/10 text-blue-500 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-neutral-500 dark:text-neutral-400">Pemesanan Menunggu</p>
                        <h3 class="text-2xl font-display font-bold text-neutral-900 dark:text-white">{{ $myBookings->where('status', 'PENDING')->count() }} Pengajuan</h3>
                    </div>
                </div>
            </div>

            <!-- Info Card -->
            <div class="bg-neutral-900 text-white rounded-[2rem] p-8 md:p-12 relative overflow-hidden">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-primary-orange/20 rounded-full blur-3xl"></div>
                <div class="relative z-10 max-w-2xl">
                    <h3 class="text-3xl font-display font-bold mb-4">Butuh Bantuan?</h3>
                    <p class="text-neutral-400 mb-8 text-lg">Gunakan fitur log keluhan jika ada fasilitas yang rusak di kamar Anda. Teknisi kami akan segera memperbaikinya.</p>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
