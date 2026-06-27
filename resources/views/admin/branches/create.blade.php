<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('branches.index') }}" class="p-2 rounded-xl bg-white dark:bg-neutral-800 text-neutral-500 hover:text-primary transition-colors border border-neutral-200 dark:border-neutral-700 shadow-sm">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="font-display text-3xl font-bold text-neutral-900 dark:text-neutral-100 leading-tight">
                        Tambah Cabang Baru
                    </h2>
                    <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                        Daftarkan properti baru ke dalam sistem manajemen NINEVENTORY.
                    </p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('branches.store') }}" method="POST" class="space-y-8">
                @csrf

                <!-- Card: Informasi Umum -->
                <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-8 sm:p-10 shadow-xl shadow-neutral-200/40 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50">
                    <div class="mb-8 border-b border-neutral-100 dark:border-neutral-700 pb-6 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-neutral-900 dark:text-white">Informasi Properti</h3>
                            <p class="text-sm text-neutral-500 dark:text-neutral-400">Detail dasar mengenai properti kos baru Anda.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2 md:col-span-2">
                            <label for="name" class="block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Nama Cabang / Gedung</label>
                            <input type="text" name="name" id="name" required class="w-full rounded-xl border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900 text-neutral-900 dark:text-white focus:ring-primary focus:border-primary transition-colors py-3 px-4 shadow-sm" placeholder="Contoh: Kos NINEVENTORY Utama">
                        </div>

                        <div class="space-y-2">
                            <label for="manager_name" class="block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Nama Pengelola (Manajer)</label>
                            <input type="text" name="manager_name" id="manager_name" required class="w-full rounded-xl border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900 text-neutral-900 dark:text-white focus:ring-primary focus:border-primary transition-colors py-3 px-4 shadow-sm" placeholder="Contoh: Budi Santoso">
                        </div>

                        <div class="space-y-2">
                            <label for="phone" class="block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Nomor Telepon Pengelola</label>
                            <input type="text" name="phone" id="phone" required class="w-full rounded-xl border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900 text-neutral-900 dark:text-white focus:ring-primary focus:border-primary transition-colors py-3 px-4 shadow-sm" placeholder="Contoh: 08123456789">
                        </div>

                        <div class="space-y-2 md:col-span-2">
                            <label for="address" class="block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Alamat Lengkap</label>
                            <textarea name="address" id="address" rows="3" required class="w-full rounded-xl border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900 text-neutral-900 dark:text-white focus:ring-primary focus:border-primary transition-colors py-3 px-4 shadow-sm" placeholder="Tuliskan alamat lengkap beserta jalan, nomor, RT/RW, kelurahan, dll."></textarea>
                        </div>
                    </div>
                </div>

                <!-- Card: Konfigurasi Tarif -->
                <div class="bg-white dark:bg-neutral-800 rounded-[2rem] p-8 sm:p-10 shadow-xl shadow-neutral-200/40 dark:shadow-none border border-neutral-100 dark:border-neutral-700/50 relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-64 h-64 bg-primary/5 rounded-bl-full blur-3xl pointer-events-none"></div>
                    
                    <div class="mb-8 border-b border-neutral-100 dark:border-neutral-700 pb-6 flex items-center gap-4 relative z-10">
                        <div class="w-12 h-12 rounded-xl bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-neutral-900 dark:text-white">Konfigurasi Tarif Utilitas</h3>
                            <p class="text-sm text-neutral-500 dark:text-neutral-400">Atur biaya langganan bulanan untuk listrik dan air di cabang ini.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 relative z-10">
                        <div class="space-y-2">
                            <label for="electricity_rate" class="block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Tarif Listrik Bulanan (Rp)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-neutral-500 font-medium">Rp</span>
                                </div>
                                <input type="number" name="electricity_rate" id="electricity_rate" min="0" value="0" class="w-full pl-12 rounded-xl border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900 text-neutral-900 dark:text-white focus:ring-primary focus:border-primary transition-colors py-3 pr-4 shadow-sm" placeholder="Contoh: 150000">
                            </div>
                            <p class="text-xs text-neutral-500">Biaya flat listrik bulanan per penyewa (kosongkan atau isi 0 jika gratis).</p>
                        </div>

                        <div class="space-y-2">
                            <label for="water_rate" class="block text-sm font-semibold text-neutral-700 dark:text-neutral-300">Tarif Air Bulanan (Rp)</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <span class="text-neutral-500 font-medium">Rp</span>
                                </div>
                                <input type="number" name="water_rate" id="water_rate" min="0" value="0" class="w-full pl-12 rounded-xl border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-900 text-neutral-900 dark:text-white focus:ring-primary focus:border-primary transition-colors py-3 pr-4 shadow-sm" placeholder="Contoh: 50000">
                            </div>
                            <p class="text-xs text-neutral-500">Biaya flat air bulanan per penyewa (kosongkan atau isi 0 jika gratis).</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 pt-6 mt-8 border-t border-neutral-200 dark:border-neutral-800">
                    <a href="{{ route('branches.index') }}" class="w-full sm:w-auto inline-flex justify-center items-center px-8 py-3 text-sm font-bold text-neutral-700 dark:text-neutral-300 bg-white dark:bg-neutral-800 border border-neutral-300 dark:border-neutral-700 hover:bg-neutral-50 dark:hover:bg-neutral-700 rounded-xl transition-colors shadow-sm">
                        Batal
                    </a>
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3 text-sm font-bold text-white bg-primary hover:bg-orange-600 rounded-xl shadow-lg shadow-primary/30 transition-transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Properti
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
