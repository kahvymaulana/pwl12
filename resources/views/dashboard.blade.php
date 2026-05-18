<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Card Info -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}
                    
                    @hasrole('mahasiswa')
                        <p class="mt-2">Saya adalah mahasiswa</p>
                    @else
                        <p class="mt-2">Saya adalah pustakawan</p>
                    @endhasrole
                </div>
            </div>

            <!-- Menu Navigasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Data Buku -->
                <a href="{{ url('/books') }}" 
                   class="block p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="text-4xl">📖</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Data Buku</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Kelola semua buku perpustakaan</p>
                        </div>
                    </div>
                </a>

                <!-- Rak Buku -->
                <a href="{{ route('bookshelves.index') }}" 
                   class="block p-6 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl hover:shadow-md transition">
                    <div class="flex items-center gap-4">
                        <div class="text-4xl">🗄️</div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Rak Buku</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Kelola rak dan lokasi buku</p>
                        </div>
                    </div>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>