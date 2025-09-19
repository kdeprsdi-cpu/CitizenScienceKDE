<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            <div class="grid grid-cols-3 gap-4">
                <div class="bg-white p-6 rounded shadow text-center">
                    <h3>Total Observasi</h3>
                    <p class="text-2xl font-bold">{{ $totalObservations }}</p>
                </div>
                <div class="bg-green-100 p-6 rounded shadow text-center">
                    <h3>Terverifikasi</h3>
                    <p class="text-2xl font-bold">{{ $verifiedObservations }}</p>
                </div>
                <div class="bg-red-100 p-6 rounded shadow text-center">
                    <h3>Belum Diverifikasi</h3>
                    <p class="text-2xl font-bold">{{ $unverifiedObservations }}</p>
                </div>
            </div>

            <a href="{{ route('observations.index') }}" class="inline-block mt-4 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Lihat Semua Observasi
            </a>

            <a href="{{ route('admin.users') }}" class="inline-block mt-4 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Kelola User
            </a>

        </div>
    </div>
</x-app-layout>
