<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-semibold text-xl text-foreground leading-tight">
            {{ __('Tenant Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 noise-overlay grid-overlay">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- My Rentals -->
            @if($myRentals->count() > 0)
            <div class="bg-card p-6 rounded-[--radius] border border-border shadow-sm border-sketch">
                <h3 class="text-lg font-display text-foreground font-semibold mb-4">My Active Rentals</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($myRentals as $rental)
                        <div class="p-4 border rounded-[--radius] bg-primary/10 border-primary/20 hover-lift relative overflow-hidden">
                            <div class="absolute right-0 top-0 w-16 h-16 bg-primary/20 rounded-bl-[100%]"></div>
                            <h4 class="text-xl font-bold text-foreground">Room {{ $rental->room->room_number }}</h4>
                            <p class="text-sm text-muted-foreground mt-2">Due Date: <span class="font-semibold text-red-500">{{ $rental->due_date->format('d M Y') }}</span> ({{ $rental->days_remaining }} days left)</p>
                            <p class="text-sm text-muted-foreground">Price: Rp {{ number_format($rental->room->price_per_month, 0, ',', '.') }} / month</p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- My Pending Bookings -->
            @if($myBookings->where('status', 'PENDING')->count() > 0)
            <div class="bg-card p-6 rounded-[--radius] border border-border shadow-sm">
                <h3 class="text-lg font-display text-foreground font-semibold mb-4">My Pending Bookings</h3>
                <div class="space-y-3">
                    @foreach($myBookings->where('status', 'PENDING') as $booking)
                        <div class="p-4 border rounded-[--radius] bg-yellow-50 dark:bg-yellow-900/10 border-yellow-200">
                            <p class="font-bold text-yellow-800 dark:text-yellow-200">Booking for Room {{ $booking->room->room_number }}</p>
                            <p class="text-sm text-yellow-700 dark:text-yellow-300">Start Date: {{ $booking->start_date->format('d M Y') }} - Status: <span class="font-semibold">Waiting Approval</span></p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Available Rooms -->
            <div class="bg-card p-6 rounded-[--radius] border border-border shadow-sm">
                <h3 class="text-lg font-display text-foreground font-semibold mb-4">Available Rooms</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($rooms as $room)
                        <div class="border rounded-[--radius] overflow-hidden hover-lift shadow-sm group">
                            <div class="h-32 bg-muted flex items-center justify-center animated-gradient">
                                <span class="text-4xl font-display font-bold text-white/50">#{{ $room->room_number }}</span>
                            </div>
                            <div class="p-5 bg-card">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-sm uppercase font-semibold text-primary tracking-wider">{{ $room->type }}</span>
                                    <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full">AVAILABLE</span>
                                </div>
                                <p class="text-2xl font-display font-bold text-foreground mb-4">Rp {{ number_format($room->price_per_month, 0, ',', '.') }}</p>
                                
                                <form action="{{ route('bookings.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                                    <div class="mb-3">
                                        <label class="block text-xs font-medium text-muted-foreground mb-1">Start Date</label>
                                        <input type="date" name="start_date" required class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                                    </div>
                                    <button type="submit" class="w-full bg-foreground text-background py-2 rounded-md font-semibold text-sm hover:bg-primary transition-colors">Book Now</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
