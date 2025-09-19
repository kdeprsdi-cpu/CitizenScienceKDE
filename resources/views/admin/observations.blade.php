<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kelola Observasi') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <table class="min-w-full border border-gray-300 dark:border-gray-700">
                        <thead>
                            <tr class="bg-gray-100 dark:bg-gray-700">
                                <th class="px-4 py-2 border">ID</th>
                                <th class="px-4 py-2 border">Spesies</th>
                                <th class="px-4 py-2 border">Deskripsi</th>
                                <th class="px-4 py-2 border">Lokasi</th>
                                <th class="px-4 py-2 border">Model AI</th>
                                <th class="px-4 py-2 border">Diupload Oleh</th>
                                <th class="px-4 py-2 border">Status</th>
                                <th class="px-4 py-2 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($observations as $obs)
                                <tr>
                                    <td class="px-4 py-2 border">{{ $obs->id }}</td>
                                    <td class="px-4 py-2 border">{{ $obs->species }}</td>
                                    <td class="px-4 py-2 border">{{ $obs->description }}</td>
                                    <td class="px-4 py-2 border">{{ $obs->location }}</td>
                                    <td class="px-4 py-2 border">{{ $obs->model }}</td>
                                    <td class="px-4 py-2 border">{{ $obs->user->name ?? '-' }}</td>
                                    <td class="px-4 py-2 border">
                                        <span class="px-2 py-1 rounded 
                                            @if($obs->status === 'verified') bg-green-200 text-green-800
                                            @else bg-gray-200 text-gray-800
                                            @endif">
                                            {{ ucfirst($obs->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 border">
                                        <form action="{{ route('admin.observations.destroy', $obs->id) }}" method="POST" onsubmit="return confirm('Yakin hapus observasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

