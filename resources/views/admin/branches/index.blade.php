<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold text-neutral-900 dark:text-neutral-100 leading-tight">
                    {{ __('Manajemen Cabang Kos') }}
                </h2>
                <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                    Kelola seluruh properti cabang NINEVENTORY Anda dalam satu tempat.
                </p>
            </div>
            
            <a href="{{ route('branches.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-primary px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-primary/30 transition-all hover:-translate-y-1 hover:shadow-xl hover:shadow-primary/40 active:translate-y-0 active:shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Cabang
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Grid Cabang -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($branches as $branch)
                    <a href="{{ route('branches.show', $branch) }}" class="block bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 transition-transform duration-300 hover:-translate-y-2 group relative overflow-hidden">
                        
                        <!-- Dekorasi Abstrak -->
                        <div class="absolute -right-10 -top-10 w-32 h-32 bg-primary/10 rounded-full blur-2xl group-hover:bg-primary/20 transition-colors"></div>
                        
                        <div class="flex justify-between items-start mb-6 relative z-10">
                            <div class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center shadow-inner">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <form action="{{ route('branches.destroy', $branch) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus cabang ini?');" class="relative z-20">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-neutral-400 hover:text-red-500 bg-neutral-100 hover:bg-red-50 dark:bg-neutral-700 dark:hover:bg-red-900/30 rounded-lg transition-colors" @click.stop>
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                        
                        <h3 class="text-2xl font-display font-bold text-neutral-900 dark:text-white relative z-10">{{ $branch->name }}</h3>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-2 flex items-start gap-2 relative z-10">
                            <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            {{ $branch->address }}
                        </p>
                        
                        <div class="h-px w-full bg-gradient-to-r from-transparent via-neutral-200 dark:via-neutral-700 to-transparent my-6"></div>
                        
                        <div class="grid grid-cols-2 gap-4 relative z-10">
                            <div>
                                <p class="text-xs font-semibold text-neutral-400 uppercase tracking-wider mb-1">Pengelola</p>
                                <p class="text-sm font-medium text-neutral-800 dark:text-neutral-200">{{ $branch->manager_name }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-neutral-400 uppercase tracking-wider mb-1">Total Kamar</p>
                                <div class="flex items-center gap-2">
                                    <span class="text-lg font-bold text-primary">{{ $branch->rooms_count }}</span>
                                    <span class="text-xs font-medium px-2 py-1 bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400 rounded-full">Aktif</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full flex flex-col items-center justify-center bg-white dark:bg-neutral-800 rounded-[2rem] p-12 text-center border border-neutral-100 dark:border-neutral-700/50">
                        <div class="w-24 h-24 bg-neutral-100 dark:bg-neutral-700 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-12 h-12 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-display font-bold text-neutral-900 dark:text-white">Belum Ada Cabang</h3>
                        <p class="text-neutral-500 mt-2 max-w-sm">Anda belum menambahkan properti kos apapun. Tambahkan cabang pertama Anda untuk mulai mengelola.</p>
                        <a href="{{ route('branches.create') }}" class="mt-6 inline-flex items-center justify-center rounded-2xl bg-neutral-900 dark:bg-white px-6 py-3 text-sm font-semibold text-white dark:text-neutral-900 transition-transform hover:-translate-y-1">
                            Tambah Cabang Sekarang
                        </a>
                    </div>
                @endforelse
            </div>
            
        </div>
    </div>
</x-app-layout>
