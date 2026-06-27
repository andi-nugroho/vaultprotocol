<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold text-neutral-900 dark:text-neutral-100 leading-tight">
                    {{ __('Manajemen Kamar Kos') }}
                </h2>
                <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                    Kelola ketersediaan, harga, dan fasilitas kamar di seluruh properti Anda.
                </p>
            </div>
            
            <button class="inline-flex items-center justify-center rounded-2xl bg-primary-orange px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-primary-orange/30 transition-all hover:-translate-y-1 hover:shadow-xl hover:shadow-primary-orange/40 active:translate-y-0 active:shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Kamar
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Filters -->
            <div class="mb-6 flex flex-col sm:flex-row gap-4 items-center justify-between">
                <div class="relative w-full sm:w-72">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" class="block w-full pl-10 pr-3 py-2 border border-neutral-200 dark:border-neutral-700 rounded-xl leading-5 bg-white dark:bg-neutral-800 text-neutral-900 dark:text-neutral-100 placeholder-neutral-500 focus:outline-none focus:ring-1 focus:ring-primary-orange focus:border-primary-orange sm:text-sm transition-colors" placeholder="Cari nomor kamar...">
                </div>
                
                <div class="flex gap-2 w-full sm:w-auto overflow-x-auto pb-2 sm:pb-0 hide-scrollbar">
                    <button class="whitespace-nowrap px-4 py-2 bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-sm font-medium rounded-xl shadow-sm">Semua</button>
                    <button class="whitespace-nowrap px-4 py-2 bg-white dark:bg-neutral-800 text-neutral-700 dark:text-neutral-300 border border-neutral-200 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700/50 text-sm font-medium rounded-xl transition-colors">Tersedia</button>
                    <button class="whitespace-nowrap px-4 py-2 bg-white dark:bg-neutral-800 text-neutral-700 dark:text-neutral-300 border border-neutral-200 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700/50 text-sm font-medium rounded-xl transition-colors">Terisi</button>
                    <button class="whitespace-nowrap px-4 py-2 bg-white dark:bg-neutral-800 text-neutral-700 dark:text-neutral-300 border border-neutral-200 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700/50 text-sm font-medium rounded-xl transition-colors">Perbaikan</button>
                </div>
            </div>

            <!-- Table Container -->
            <div class="bg-white dark:bg-neutral-800 rounded-[2rem] shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-700/50">
                        <thead class="bg-neutral-50/50 dark:bg-neutral-800/50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-neutral-500 uppercase tracking-wider">No. Kamar</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-neutral-500 uppercase tracking-wider">Cabang & Lantai</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-neutral-500 uppercase tracking-wider">Tipe</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-neutral-500 uppercase tracking-wider">Harga/Bulan</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-neutral-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-neutral-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-neutral-800 divide-y divide-neutral-100 dark:divide-neutral-700/50">
                            @forelse($rooms as $room)
                                <tr class="hover:bg-neutral-50/50 dark:hover:bg-neutral-700/20 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="h-10 w-10 shrink-0 bg-neutral-100 dark:bg-neutral-700 rounded-xl flex items-center justify-center text-neutral-600 dark:text-neutral-300 font-display font-bold text-lg">
                                                {{ $room->room_number }}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-neutral-900 dark:text-white">{{ $room->branch ? $room->branch->name : 'N/A' }}</div>
                                        <div class="text-sm text-neutral-500">Lantai {{ $room->floor }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-neutral-100 text-neutral-800 dark:bg-neutral-700 dark:text-neutral-200">
                                            {{ $room->type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-neutral-900 dark:text-white">
                                        Rp {{ number_format($room->price_per_month, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($room->status === 'AVAILABLE')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400">
                                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span> Tersedia
                                            </span>
                                        @elseif($room->status === 'OCCUPIED')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 dark:bg-blue-500/20 dark:text-blue-400">
                                                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-1.5"></span> Terisi
                                            </span>
                                        @elseif($room->status === 'MAINTENANCE')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400">
                                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full mr-1.5"></span> Perbaikan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-neutral-100 text-neutral-700 dark:bg-neutral-700 dark:text-neutral-300">
                                                {{ $room->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button class="p-2 text-neutral-400 hover:text-blue-500 bg-white dark:bg-neutral-800 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg border border-neutral-200 dark:border-neutral-700 transition-colors" title="Edit">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                                </svg>
                                            </button>
                                            <button class="p-2 text-neutral-400 hover:text-red-500 bg-white dark:bg-neutral-800 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg border border-neutral-200 dark:border-neutral-700 transition-colors" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-neutral-500 dark:text-neutral-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-12 h-12 mb-4 text-neutral-300 dark:text-neutral-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                            <p class="text-base font-medium">Belum ada data kamar</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="bg-white dark:bg-neutral-800 px-6 py-4 border-t border-neutral-100 dark:border-neutral-700/50 flex items-center justify-between">
                    <p class="text-sm text-neutral-500 dark:text-neutral-400">Menampilkan <span class="font-medium text-neutral-900 dark:text-white">{{ $rooms->count() }}</span> kamar</p>
                    <div class="flex gap-2">
                        <button class="px-3 py-1.5 border border-neutral-200 dark:border-neutral-700 text-neutral-400 dark:text-neutral-500 rounded-lg cursor-not-allowed">
                            Sebelumnya
                        </button>
                        <button class="px-3 py-1.5 border border-neutral-200 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700 text-neutral-700 dark:text-neutral-300 rounded-lg transition-colors">
                            Selanjutnya
                        </button>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
