<x-app-layout>
    @php
        $feature = request('feature', 'Fitur Ini');
        
        // Define dynamic icons and colors based on feature keyword
        $featureLower = strtolower($feature);
        $iconClass = 'text-primary-orange';
        $bgClass = 'bg-primary-orange/10';
        
        if (str_contains($featureLower, 'keuangan') || str_contains($featureLower, 'finance')) {
            $iconClass = 'text-green-500';
            $bgClass = 'bg-green-500/10';
        } elseif (str_contains($featureLower, 'laporan') || str_contains($featureLower, 'report')) {
            $iconClass = 'text-blue-500';
            $bgClass = 'bg-blue-500/10';
        } elseif (str_contains($featureLower, 'pengaturan') || str_contains($featureLower, 'setting')) {
            $iconClass = 'text-neutral-500';
            $bgClass = 'bg-neutral-500/10';
        }
    @endphp

    <div class="h-[80vh] flex flex-col items-center justify-center text-center px-4">
        
        <!-- Animated Construction/Development Icon -->
        <div class="w-32 h-32 {{ $bgClass }} {{ $iconClass }} rounded-full flex items-center justify-center mb-8 relative group">
            
            <!-- Rotating Gear Background -->
            <svg class="absolute w-24 h-24 opacity-20 animate-spin-slow" style="animation-duration: 8s;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            
            <!-- Core Icon based on feature -->
            <div class="relative z-10 bg-white dark:bg-neutral-900 rounded-2xl p-4 shadow-xl border border-neutral-100 dark:border-neutral-800">
                @if(str_contains($featureLower, 'keuangan') || str_contains($featureLower, 'finance'))
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @elseif(str_contains($featureLower, 'laporan') || str_contains($featureLower, 'report'))
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                @elseif(str_contains($featureLower, 'pengaturan') || str_contains($featureLower, 'setting'))
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                @else
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                @endif
            </div>
            
            <!-- Sparkles -->
            <div class="absolute -top-4 -right-4 w-6 h-6 text-yellow-400 animate-bounce">✨</div>
            <div class="absolute -bottom-2 -left-4 w-4 h-4 text-primary-orange animate-pulse">🌟</div>
        </div>
        
        <!-- Typography -->
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-neutral-100 dark:bg-neutral-800 rounded-full text-xs font-bold uppercase tracking-widest text-neutral-500 mb-4">
            <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
            Sedang Dalam Pengembangan
        </div>
        
        <h2 class="text-3xl sm:text-4xl font-display font-black text-neutral-900 dark:text-white mb-4">
            <span class="{{ $iconClass }}">{{ $feature }}</span> Segera Hadir!
        </h2>
        
        <p class="text-neutral-500 dark:text-neutral-400 max-w-lg mx-auto mb-10 text-lg leading-relaxed">
            Tim developer (Antigravity) sedang meracik fitur <strong>{{ $feature }}</strong> agar menjadi sempurna untuk Anda. Harap bersabar ya!
        </p>
        
        <!-- Action Button -->
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 rounded-2xl font-bold hover:-translate-y-1 hover:shadow-xl transition-all">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Dashboard
        </a>
    </div>
</x-app-layout>
