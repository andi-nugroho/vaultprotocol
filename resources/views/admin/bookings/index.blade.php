<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-display text-3xl font-bold text-neutral-900 dark:text-neutral-100 leading-tight">
                    {{ __('Pemesanan (Lease Agreements)') }}
                </h2>
                <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                    Kelola dan tinjau semua pengajuan pemesanan kamar dari calon penghuni.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-6 shadow-xl shadow-neutral-200/50 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-neutral-200 dark:border-neutral-700">
                                <th class="pb-4 pt-2 px-4 font-bold text-neutral-900 dark:text-white uppercase tracking-wider text-xs">Penghuni</th>
                                <th class="pb-4 pt-2 px-4 font-bold text-neutral-900 dark:text-white uppercase tracking-wider text-xs">Kamar & Cabang</th>
                                <th class="pb-4 pt-2 px-4 font-bold text-neutral-900 dark:text-white uppercase tracking-wider text-xs">Tanggal Mulai</th>
                                <th class="pb-4 pt-2 px-4 font-bold text-neutral-900 dark:text-white uppercase tracking-wider text-xs">Status</th>
                                <th class="pb-4 pt-2 px-4 font-bold text-neutral-900 dark:text-white uppercase tracking-wider text-xs text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100 dark:divide-neutral-700/50">
                            @forelse($bookings as $booking)
                            <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-700/30 transition-colors group">
                                <td class="py-4 px-4 align-middle">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-primary-orange text-white flex items-center justify-center font-bold">
                                            {{ substr($booking->user->name ?? '?', 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-neutral-900 dark:text-white">{{ $booking->user->name ?? 'Unknown User' }}</div>
                                            <div class="text-xs text-neutral-500">{{ $booking->user->email ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 align-middle text-sm">
                                    <div class="font-bold text-neutral-900 dark:text-white">Kamar {{ $booking->room->room_number ?? '?' }}</div>
                                    <div class="text-xs text-neutral-500">{{ $booking->room->branch->name ?? 'Unknown Branch' }}</div>
                                </td>
                                <td class="py-4 px-4 align-middle text-sm text-neutral-500">
                                    {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                </td>
                                <td class="py-4 px-4 align-middle">
                                    @if($booking->status === 'PENDING')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400">Menunggu</span>
                                    @elseif($booking->status === 'APPROVED')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-400">Disetujui</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400">Ditolak</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 align-middle text-right">
                                    @if($booking->status === 'PENDING')
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <form action="{{ route('bookings.approve', $booking) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-green-100 hover:bg-green-200 text-green-700 rounded-lg text-xs font-bold transition-colors">Setujui</button>
                                        </form>
                                        <form action="{{ route('bookings.reject', $booking) }}" method="POST" class="inline-block">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg text-xs font-bold transition-colors">Tolak</button>
                                        </form>
                                    </div>
                                    @else
                                    <span class="text-xs text-neutral-400 italic">Telah Diproses</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-neutral-500">
                                    Tidak ada data pemesanan saat ini.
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
