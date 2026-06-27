<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-foreground leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 noise-overlay grid-overlay">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Keuangan Laba-Rugi -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-card p-6 rounded-[--radius] border border-border hover-lift border-sketch shadow-sm">
                    <h3 class="text-muted-foreground text-sm uppercase tracking-widest font-semibold mb-2">Total Income</h3>
                    <p class="text-3xl font-display text-primary">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                </div>
                <div class="bg-card p-6 rounded-[--radius] border border-border hover-lift shadow-sm">
                    <h3 class="text-muted-foreground text-sm uppercase tracking-widest font-semibold mb-2">Total Expense</h3>
                    <p class="text-3xl font-display text-destructive">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p>
                </div>
                <div class="bg-card p-6 rounded-[--radius] border border-border hover-lift shadow-sm animated-gradient text-white">
                    <h3 class="text-white/80 text-sm uppercase tracking-widest font-semibold mb-2">Net Income</h3>
                    <p class="text-3xl font-display font-bold">Rp {{ number_format($netIncome, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Visual Room Matrix -->
            <div class="bg-card p-6 rounded-[--radius] border border-border shadow-sm">
                <h3 class="text-lg font-display text-foreground font-semibold mb-4">Room Status Matrix</h3>
                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 lg:grid-cols-6 gap-3">
                    @foreach($rooms as $room)
                        @php
                            $bgClass = 'bg-muted'; // DEFAULT
                            $borderClass = 'border-border';
                            $textClass = 'text-foreground';
                            if($room->status === 'AVAILABLE') {
                                $bgClass = 'bg-green-100 dark:bg-green-900/30';
                                $borderClass = 'border-green-300 dark:border-green-700';
                                $textClass = 'text-green-800 dark:text-green-300';
                            } elseif($room->status === 'BOOKED') {
                                $bgClass = 'bg-yellow-100 dark:bg-yellow-900/30';
                                $borderClass = 'border-yellow-300 dark:border-yellow-700';
                                $textClass = 'text-yellow-800 dark:text-yellow-300';
                            } elseif($room->status === 'OCCUPIED') {
                                $bgClass = 'bg-red-100 dark:bg-red-900/30';
                                $borderClass = 'border-red-300 dark:border-red-700';
                                $textClass = 'text-red-800 dark:text-red-300';
                            }
                        @endphp
                        <div class="{{ $bgClass }} {{ $borderClass }} border rounded-[--radius] p-3 text-center hover-lift cursor-pointer relative overflow-hidden subtle-pulse">
                            <span class="block text-xs uppercase tracking-wider {{ $textClass }} opacity-80">{{ $room->type }}</span>
                            <span class="block text-xl font-display font-bold {{ $textClass }}">{{ $room->room_number }}</span>
                            <span class="block text-[10px] {{ $textClass }} mt-1 font-semibold">{{ $room->status }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pending Bookings -->
            <div class="bg-card p-6 rounded-[--radius] border border-border shadow-sm">
                <h3 class="text-lg font-display text-foreground font-semibold mb-4">Pending Bookings</h3>
                @if($pendingBookings->count() > 0)
                    <div class="space-y-4">
                        @foreach($pendingBookings as $booking)
                            <div class="flex flex-col md:flex-row items-center justify-between p-4 border rounded-[--radius] bg-muted/30">
                                <div>
                                    <p class="font-bold text-foreground">{{ $booking->user->name }} - Room {{ $booking->room->room_number }}</p>
                                    <p class="text-sm text-muted-foreground">Start: {{ $booking->start_date->format('d M Y') }}</p>
                                </div>
                                <div class="flex gap-2 mt-3 md:mt-0">
                                    <form action="{{ route('bookings.approve', $booking->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-sm font-semibold transition-colors">Approve</button>
                                    </form>
                                    <form action="{{ route('bookings.reject', $booking->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 text-sm font-semibold transition-colors">Reject</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted-foreground">No pending bookings.</p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
