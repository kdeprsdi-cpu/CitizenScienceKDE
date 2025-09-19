<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Observasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-5xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Daftar Observasi</h1>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-2 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-4 flex gap-2">
            <a href="{{ route('observations.create') }}" 
               class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                + Tambah Observasi
            </a>

            <a href="{{ route('dashboard') }}" 
               class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                ⬅️ Kembali ke Dashboard
            </a>
        </div>

        <table class="w-full border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border border-gray-300 px-4 py-2">Spesies</th>
                    <th class="border border-gray-300 px-4 py-2">Lokasi</th>
                    <th class="border border-gray-300 px-4 py-2">Koordinat</th>
                    <th class="border border-gray-300 px-4 py-2">Model AI</th>
                    <th class="border border-gray-300 px-4 py-2">Foto</th>
                    <th class="border border-gray-300 px-4 py-2">Status / Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($observations as $obs)
                    <tr>
                        <td class="border px-4 py-2">{{ $obs->species }}</td>
                        <td class="border px-4 py-2">{{ $obs->location_name }}</td>
                        <td class="border px-4 py-2">{{ $obs->latitude }}, {{ $obs->longitude }}</td>
                        <td class="border px-4 py-2">{{ $obs->ai_model }}</td>
                        <td class="border px-4 py-2">
                            @if($obs->photo)
                                <img src="{{ asset('storage/'.$obs->photo) }}" alt="Foto" class="h-16">
                            @else
                                -
                            @endif
                        </td>
                        <td class="border px-4 py-2">
                            {{-- Tombol verifikasi hanya untuk Admin & Verifikator --}}
                            @if(auth()->user()->isAdmin() || auth()->user()->isVerifier())
                                @if(!$obs->verified)
                                    <form action="{{ route('observations.verify', $obs->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" 
                                                class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                            Verifikasi
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-500 font-semibold">Sudah Diverifikasi</span>
                                @endif
                            @else
                                {{-- User biasa hanya melihat status --}}
                                {{ $obs->verified ? 'Verified' : 'Unverified' }}
                            @endif
                        </td>
                        <td class="px-4 py-2 border">
                            <a href="{{ route('observations.verifikatorDetail', $obs->id) }}" 
                               class="px-3 py-1 bg-blue-500 text-white rounded">
                               Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center p-4">Belum ada observasi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>

