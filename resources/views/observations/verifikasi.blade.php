<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Verifikasi Observasi
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @forelse($observations as $observation)
            <div class="p-4 border rounded mb-4">
                <p><strong>Spesies:</strong> {{ $observation->species }}</p>
                <p><strong>Deskripsi:</strong> {{ $observation->description }}</p>
                <p><strong>Status:</strong> {{ ucfirst($observation->status) }}</p>

                @if($observation->photo)
                    <img src="{{ asset('storage/'.$observation->photo) }}" 
                         alt="Foto Observasi" 
                         class="w-40 h-40 object-cover mt-2">
                @endif

                <form action="{{ route('observations.verify', $observation->id) }}" method="POST" class="mt-2">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded">
                        Verifikasi
                    </button>
                </form>
            </div>
        @empty
            <p>Tidak ada observasi yang perlu diverifikasi.</p>
        @endforelse
    </div>
</x-app-layout>
