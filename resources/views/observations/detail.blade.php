<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Observasi') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <h3 class="text-lg font-bold mb-4">Informasi Observasi</h3>
                <table class="min-w-full border border-gray-300 dark:border-gray-700 mb-6">
                    <tr>
                        <th class="px-4 py-2 border w-40">ID</th>
                        <td class="px-4 py-2 border">{{ $observation->id }}</td>
                    </tr>
                    <tr>
                        <th class="px-4 py-2 border">Spesies</th>
                        <td class="px-4 py-2 border">{{ $observation->species }}</td>
                    </tr>
                    <tr>
                        <th class="px-4 py-2 border">Deskripsi</th>
                        <td class="px-4 py-2 border">{{ $observation->description }}</td>
                    </tr>
                    <tr>
                        <th class="px-4 py-2 border">Lokasi</th>
                        <td class="px-4 py-2 border">{{ $observation->location }}</td>
                    </tr>
                    <tr>
                        <th class="px-4 py-2 border">Model AI</th>
                        <td class="px-4 py-2 border">{{ $observation->model }}</td>
                    </tr>
                    <tr>
                        <th class="px-4 py-2 border">Status</th>
                        <td class="px-4 py-2 border">
                            <span class="px-2 py-1 rounded 
                                @if($observation->status === 'verified') bg-green-200 text-green-800
                                @elseif($observation->status === 'rejected') bg-red-200 text-red-800
                                @else bg-gray-200 text-gray-800
                                @endif">
                                {{ ucfirst($observation->status ?? 'pending') }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="px-4 py-2 border">Diupload Oleh</th>
                        <td class="px-4 py-2 border">{{ $observation->user->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th class="px-4 py-2 border">Hasil NLP</th>
                        <td class="px-4 py-2 border">{{ $observation->nlp_result ?? '-' }}</td>
                    </tr>
                </table>

                @if($observation->photo)
                    <h3 class="text-lg font-bold mb-2">Foto Observasi</h3>
                    <img src="{{ asset('storage/' . $observation->photo) }}" 
                         alt="Foto Observasi" 
                         class="max-w-sm rounded border mb-6">
                @endif

                <div class="flex space-x-2">
                    @if($observation->status !== 'verified')
                        <form action="{{ route('observations.verify', $observation->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">
                                Verifikasi
                            </button>
                        </form>
                    @endif

                    @if($observation->status !== 'rejected')
                        <form action="{{ route('observations.reject', $observation->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">
                                Tolak
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
