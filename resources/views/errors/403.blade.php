<x-app-layout>
    <div class="h-[80vh] flex flex-col items-center justify-center text-center px-4">
        <!-- Icon Access Denied -->
        <div class="w-24 h-24 bg-red-100 text-red-500 rounded-full flex items-center justify-center mb-8 relative">
            <div class="absolute inset-0 bg-red-500/20 rounded-full animate-ping"></div>
            <svg class="w-12 h-12 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        
        <!-- Typography -->
        <h1 class="text-6xl font-display font-black text-neutral-900 dark:text-white mb-4">403</h1>
        <h2 class="text-2xl font-bold text-neutral-800 dark:text-neutral-200 mb-2">Akses Ditolak (Access Denied)</h2>
        <p class="text-neutral-500 dark:text-neutral-400 max-w-md mx-auto mb-8">
            Maaf, akun Anda tidak memiliki hak akses tingkat Administrator untuk melihat atau memodifikasi halaman ini.
        </p>
        
        <!-- Action Button -->
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 rounded-2xl font-bold hover:-translate-y-1 hover:shadow-xl transition-all">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Dashboard Utama
        </a>
    </div>
</x-app-layout>
