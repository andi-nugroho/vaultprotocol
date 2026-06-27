<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold text-neutral-900 dark:text-neutral-100 leading-tight">
                    {{ __('Tagihan & Pembayaran') }}
                </h2>
                <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                    Pantau status pembayaran, verifikasi bukti transfer, dan ingatkan penyewa yang menunggak.
                </p>
            </div>
            
            <button class="inline-flex items-center justify-center rounded-2xl bg-neutral-900 dark:bg-white px-6 py-3 text-sm font-semibold text-white dark:text-neutral-900 shadow-lg transition-transform hover:-translate-y-1">
                <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Tagihan Manual
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Filter Bar -->
            <div class="mb-6 flex flex-col sm:flex-row gap-4 items-center justify-between">
                <div class="flex gap-2 w-full sm:w-auto overflow-x-auto pb-2 sm:pb-0 hide-scrollbar">
                    <button class="whitespace-nowrap px-4 py-2 bg-neutral-900 dark:bg-white text-white dark:text-neutral-900 text-sm font-medium rounded-xl shadow-sm">Semua Tagihan</button>
                    <button class="whitespace-nowrap px-4 py-2 bg-white dark:bg-neutral-800 text-neutral-700 dark:text-neutral-300 border border-neutral-200 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700/50 text-sm font-medium rounded-xl transition-colors">Belum Dibayar</button>
                    <button class="whitespace-nowrap px-4 py-2 bg-white dark:bg-neutral-800 text-neutral-700 dark:text-neutral-300 border border-neutral-200 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700/50 text-sm font-medium rounded-xl transition-colors">Jatuh Tempo</button>
                    <button class="whitespace-nowrap px-4 py-2 bg-white dark:bg-neutral-800 text-neutral-700 dark:text-neutral-300 border border-neutral-200 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700/50 text-sm font-medium rounded-xl transition-colors">Lunas</button>
                </div>
                
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <select class="block w-full pl-10 pr-10 py-2 border border-neutral-200 dark:border-neutral-700 rounded-xl leading-5 bg-white dark:bg-neutral-800 text-neutral-900 dark:text-neutral-100 focus:outline-none focus:ring-1 focus:ring-primary-orange focus:border-primary-orange sm:text-sm appearance-none">
                        <option>Bulan Ini ({{ date('M Y') }})</option>
                        <option>Bulan Lalu</option>
                        <option>Semua Waktu</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="bg-white dark:bg-neutral-800 rounded-[2rem] shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-700/50">
                        <thead class="bg-neutral-50/50 dark:bg-neutral-800/50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-neutral-500 uppercase tracking-wider">No. Invoice</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-neutral-500 uppercase tracking-wider">Penghuni & Kamar</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-neutral-500 uppercase tracking-wider">Nominal</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-neutral-500 uppercase tracking-wider">Jatuh Tempo</th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-neutral-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-neutral-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-neutral-800 divide-y divide-neutral-100 dark:divide-neutral-700/50">
                            @forelse($invoices as $invoice)
                                <tr class="hover:bg-neutral-50/50 dark:hover:bg-neutral-700/20 transition-colors group">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold font-mono text-neutral-900 dark:text-neutral-100">
                                            #INV-{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 shrink-0 bg-neutral-100 dark:bg-neutral-700 rounded-xl flex items-center justify-center text-neutral-600 dark:text-neutral-300 font-display font-bold">
                                                {{ $invoice->rental && $invoice->rental->room ? $invoice->rental->room->room_number : '?' }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-semibold text-neutral-900 dark:text-white">
                                                    {{ $invoice->rental && $invoice->rental->user ? $invoice->rental->user->name : 'Unknown User' }}
                                                </div>
                                                <div class="text-xs text-neutral-500">
                                                    {{ $invoice->rental && $invoice->rental->room && $invoice->rental->room->branch ? $invoice->rental->room->branch->name : 'N/A' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-neutral-900 dark:text-white">
                                        Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm {{ $invoice->due_date && $invoice->due_date->isPast() && $invoice->status !== 'PAID' ? 'text-red-500 font-bold' : 'text-neutral-900 dark:text-neutral-300' }}">
                                            {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : '-' }}
                                        </div>
                                        @if($invoice->due_date && $invoice->due_date->isPast() && $invoice->status !== 'PAID')
                                            <div class="text-xs text-red-500">Terlambat {{ $invoice->due_date->diffInDays(now()) }} hari</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($invoice->status === 'PAID')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400">
                                                Lunas
                                            </span>
                                        @elseif($invoice->status === 'OVERDUE' || ($invoice->due_date && $invoice->due_date->isPast()))
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400">
                                                Jatuh Tempo
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400">
                                                Belum Dibayar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            @if($invoice->status !== 'PAID')
                                            <button class="px-3 py-1.5 text-xs font-bold text-white bg-primary-orange hover:bg-orange-600 rounded-lg shadow-sm transition-colors" title="Kirim Pengingat">
                                                Ingatkan
                                            </button>
                                            @endif
                                            <button class="p-2 text-neutral-400 hover:text-blue-500 bg-white dark:bg-neutral-800 hover:bg-blue-50 dark:hover:bg-blue-900/30 rounded-lg border border-neutral-200 dark:border-neutral-700 transition-colors" title="Detail">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-neutral-500 dark:text-neutral-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="w-16 h-16 bg-neutral-100 dark:bg-neutral-700 rounded-full flex items-center justify-center mb-4 text-neutral-400">
                                                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                            <p class="text-base font-medium">Belum ada data tagihan</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </div>
</x-app-layout>
