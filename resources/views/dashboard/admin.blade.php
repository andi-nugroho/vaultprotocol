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

            <!-- Forms Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Add New Room Form -->
                <div class="bg-card p-6 rounded-[--radius] border border-border shadow-sm">
                    <h3 class="text-lg font-display text-foreground font-semibold mb-4">Add New Room</h3>
                    <form action="{{ route('rooms.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-muted-foreground mb-1">Room Number</label>
                            <input type="text" name="room_number" required class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-muted-foreground mb-1">Type</label>
                                <select name="type" class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                                    <option value="STANDARD">Standard</option>
                                    <option value="DELUXE">Deluxe</option>
                                    <option value="SUITE">Suite</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-muted-foreground mb-1">Price (Rp/Month)</label>
                                <input type="number" name="price_per_month" required class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-muted-foreground mb-1">Facilities (Comma separated)</label>
                            <input type="text" name="facilities" placeholder="AC, Wifi, Kamar Mandi Dalam" class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                        </div>
                        <button type="submit" class="w-full bg-primary text-primary-foreground py-2 rounded-md font-semibold text-sm hover:opacity-90 transition-opacity">Save Room</button>
                    </form>
                </div>

                <!-- Add Operational Expense Form -->
                <div class="bg-card p-6 rounded-[--radius] border border-border shadow-sm">
                    <h3 class="text-lg font-display text-foreground font-semibold mb-4">Record Expense</h3>
                    <form action="{{ route('expenses.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-muted-foreground mb-1">Expense Title</label>
                            <input type="text" name="title" required placeholder="e.g., Bayar Listrik, Gaji Penjaga" class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-muted-foreground mb-1">Amount (Rp)</label>
                                <input type="number" name="amount" required class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-muted-foreground mb-1">Date</label>
                                <input type="date" name="expense_date" required value="{{ date('Y-m-d') }}" class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-destructive text-destructive-foreground py-2 rounded-md font-semibold text-sm hover:opacity-90 transition-opacity">Record Expense</button>
                    </form>
                </div>
            </div>

        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
            <!-- User/Tenant Management Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Tenant List -->
                <div class="lg:col-span-2 bg-card p-6 rounded-[--radius] border border-border shadow-sm">
                    <h3 class="text-lg font-display text-foreground font-semibold mb-4">Manage Tenants</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-muted-foreground">
                            <thead class="text-xs text-foreground uppercase bg-muted/50">
                                <tr>
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tenants as $tenant)
                                <tr class="border-b border-border hover:bg-muted/30 transition-colors">
                                    <td class="px-4 py-3 font-semibold text-foreground">{{ $tenant->name }}</td>
                                    <td class="px-4 py-3">{{ $tenant->email }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <form action="{{ route('users.destroy', $tenant->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this tenant?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-destructive hover:underline text-xs font-semibold">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                                @if($tenants->isEmpty())
                                <tr>
                                    <td colspan="3" class="px-4 py-4 text-center text-muted-foreground">No tenants found.</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Add Tenant Form -->
                <div class="bg-card p-6 rounded-[--radius] border border-border shadow-sm">
                    <h3 class="text-lg font-display text-foreground font-semibold mb-4">Add New Tenant</h3>
                    <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-muted-foreground mb-1">Full Name</label>
                            <input type="text" name="name" required placeholder="John Doe" class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-muted-foreground mb-1">Email Address</label>
                            <input type="email" name="email" required placeholder="tenant@example.com" class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-muted-foreground mb-1">Phone Number</label>
                            <input type="text" name="phone" required placeholder="08123456789" class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-muted-foreground mb-1">Password</label>
                            <input type="password" name="password" required placeholder="••••••••" class="w-full text-sm border-border rounded-md bg-input text-foreground focus:ring-primary focus:border-primary">
                        </div>
                        <button type="submit" class="w-full bg-primary text-primary-foreground py-2 rounded-md font-semibold text-sm hover:opacity-90 transition-opacity">Create Tenant</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
