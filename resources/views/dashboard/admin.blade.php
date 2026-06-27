<x-app-layout>
    <div class="space-y-10 max-w-7xl mx-auto pb-20 pt-8" x-cloak>
        @include('dashboard.admin.overview')
        @include('dashboard.admin.rooms')
        @include('dashboard.admin.tenants')
        @include('dashboard.admin.bookings')
        @include('dashboard.admin.finance')
    </div>
</x-app-layout>
