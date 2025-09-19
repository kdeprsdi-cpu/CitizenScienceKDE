<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    {{ __("You're logged in!") }}

                    <!-- ✅ Tombol daftar observasi -->
                    <div class="flex gap-2 mb-6">
                        <a href="{{ route('observations.index') }}"
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            📋 Daftar Observasi
                        </a>
                    </div>
                    
                    <!-- ✅ Statistik dashboard -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white p-4 rounded shadow">
                            <h3 class="font-bold text-black text-lg">Total Observasi</h3>
                            <p class="text-3xl font-extrabold text-gray-900">{{ $totalObservations }}</p>
                        </div>
                        <div class="bg-white p-4 rounded shadow">
                            <h3 class="font-bold text-black text-lg">Diverifikasi</h3>
                            <p class="text-3xl font-extrabold text-green-700">{{ $verifiedObservations }}</p>
                        </div>
                        <div class="bg-white p-4 rounded shadow">
                            <h3 class="font-bold text-black text-lg">Belum Diverifikasi</h3>
                            <p class="text-3xl font-extrabold text-red-600">{{ $unverifiedObservations }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
