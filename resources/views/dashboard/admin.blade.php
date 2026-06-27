<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold text-neutral-900 dark:text-neutral-100 leading-tight">
                    {{ __('Overview') }}
                </h2>
                <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                    Selamat datang kembali di Dashboard NINEVENTORY.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Kamar -->
                <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 flex items-center gap-4 hover-lift">
                    <div class="w-14 h-14 bg-primary-orange/10 text-primary-orange rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-neutral-500 dark:text-neutral-400">Total Kamar Kos</p>
                        <h3 class="text-2xl font-display font-bold text-neutral-900 dark:text-white">{{ $rooms->count() }} Unit</h3>
                    </div>
                </div>

                <!-- Penghuni Aktif -->
                <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 flex items-center gap-4 hover-lift">
                    <div class="w-14 h-14 bg-blue-500/10 text-blue-500 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-neutral-500 dark:text-neutral-400">Penghuni Aktif</p>
                        <h3 class="text-2xl font-display font-bold text-neutral-900 dark:text-white">{{ $tenants->count() }} Orang</h3>
                    </div>
                </div>

                <!-- Laba Berjalan -->
                <div class="bg-primary-orange text-white rounded-[2rem] p-6 shadow-xl shadow-primary-orange/20 relative overflow-hidden flex items-center gap-4 hover-lift">
                    <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/20 rounded-full blur-2xl"></div>
                    <div class="w-14 h-14 bg-white/20 backdrop-blur-sm text-white rounded-2xl flex items-center justify-center shrink-0 border border-white/20 z-10 relative">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="z-10 relative">
                        <p class="text-sm font-semibold text-white/80">Laba Bulan Ini</p>
                        <h3 class="text-2xl font-display font-bold text-white">Rp {{ number_format($netIncome, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

            <!-- Pending Bookings Alert -->
            @if($pendingBookings->count() > 0)
            <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700/50 rounded-2xl p-6 flex items-start sm:items-center gap-4">
                <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-amber-800 dark:text-amber-400">Pemesanan Baru Menunggu Konfirmasi!</h4>
                    <p class="text-sm text-amber-600 dark:text-amber-300">Ada {{ $pendingBookings->count() }} pengajuan sewa baru yang butuh persetujuan Anda.</p>
                </div>
                <a href="{{ route('bookings.index') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-bold rounded-lg transition-colors">Tinjau Sekarang</a>
            </div>
            @endif

            <!-- Info Card -->
            <div class="bg-neutral-900 text-white rounded-[2rem] p-8 md:p-12 relative overflow-hidden">
                <div class="absolute -right-20 -top-20 w-64 h-64 bg-primary-orange/20 rounded-full blur-3xl"></div>
                <div class="relative z-10 max-w-2xl">
                    <h3 class="text-3xl font-display font-bold mb-4">Gunakan Menu Samping untuk Mengelola Properti</h3>
                    <p class="text-neutral-400 mb-8 text-lg">Pusat kontrol operasional NINEVENTORY kini terbagi ke dalam modul yang lebih spesifik dan rapih untuk kemudahan manajemen.</p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('rooms.index') }}" class="px-6 py-3 bg-white text-neutral-900 rounded-xl font-bold hover:bg-neutral-100 transition-colors">Kelola Kamar</a>
                        <a href="{{ route('invoices.index') }}" class="px-6 py-3 border border-neutral-700 hover:border-neutral-500 rounded-xl font-bold transition-colors">Cek Tagihan</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
