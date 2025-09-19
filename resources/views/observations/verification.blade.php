<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Verifikasi Observasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-2 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border px-4 py-2">Spesies</th>
                            <th class="border px-4 py-2">Lokasi</th>
                            <th class="border px-4 py-2">Koordinat</th>
                            <th class="border px-4 py-2">Foto</th>
                            <th class="border px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($observations as $obs)
                        <tr>
                            <td class="border px-4 py-2">{{ $obs->species }}</td>
                            <td class="border px-4 py-2">{{ $obs->location_name }}</td>
                            <td class="border px-4 py-2">{{ $obs->latitude }}, {{ $obs->longitude }}</td>
                            <td class="border px-4 py-2">
                                @if($obs->photo)
                                    <img src="{{ asset('storage/'.$obs->photo) }}" alt="Foto" class="h-16">
                                @else
                                    -
                                @endif
                            </td>
                            <td class="border px-4 py-2">
                                <form action="{{ route('observations.verify', $obs->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                        Verifikasi
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center p-4">Tidak ada observasi yang perlu diverifikasi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <a href="{{ route('dashboard') }}" class="mt-4 inline-block bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    ⬅️ Kembali ke Dashboard
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
