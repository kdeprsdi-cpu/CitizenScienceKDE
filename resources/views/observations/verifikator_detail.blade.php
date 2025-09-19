<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Detail Observasi') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg p-6">
                
                <h3 class="text-lg font-bold mb-4">{{ $observation->species }}</h3>
                
                <p class="mb-2"><strong>Deskripsi:</strong> {{ $observation->description ?? '-' }}</p>
                <p class="mb-2"><strong>Lokasi:</strong> {{ $observation->location_name ?? '-' }}</p>
                <p class="mb-2"><strong>Koordinat:</strong> {{ $observation->latitude }}, {{ $observation->longitude }}</p>
                <p class="mb-2"><strong>Tanggal:</strong> {{ $observation->created_at->format('d M Y H:i') }}</p>

                @if($observation->photo)
                    <div class="mt-4">
                        <img src="{{ asset('storage/' . $observation->photo) }}" alt="Foto Observasi" class="rounded-lg w-64">
                    </div>
                @endif

                <div class="mt-6 flex gap-4">
                    {{-- Tombol Verifikasi --}}
                    <form action="{{ route('observations.verify', ['observation' => $observation->id]) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            ✅ Verifikasi
                        </button>
                    </form>

                    {{-- Tombol kembali --}}
                    <a href="{{ route('observations.verifikatorIndex') }}" 
                       class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        ⬅ Kembali
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
