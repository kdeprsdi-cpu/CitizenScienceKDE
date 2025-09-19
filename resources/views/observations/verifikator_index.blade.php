<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Observasi untuk Diverifikasi') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                @if($observations->isEmpty())
                    <p class="text-gray-600 dark:text-gray-400">
                        Tidak ada observasi menunggu verifikasi.
                    </p>
                @else
                    <table class="min-w-full text-sm text-left">
                        <thead>
                            <tr>
                                <th class="px-6 py-3">Spesies</th>
                                <th class="px-6 py-3">Deskripsi</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($observations as $obs)
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-6 py-4">{{ $obs->species }}</td>
                                    <td class="px-6 py-4">{{ Str::limit($obs->description, 50) }}</td>
                                    <td class="px-6 py-4">{{ $obs->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-4">{{ $obs->status }}</td>
                                    <td class="px-6 py-4 flex gap-2">
                                        <a href="{{ route('observations.verifikatorDetail', $obs->id) }}" 
                                           class="text-blue-600 hover:underline">
                                           Detail
                                        </a>

                                        <form action="{{ route('observations.verify', $obs->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-green-600 hover:underline">
                                                Verify
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
