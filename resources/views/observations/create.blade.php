<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah Observasi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-6">

                {{-- Form Observasi --}}
                <form action="{{ route('observations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="species" class="block font-medium">Spesies</label>
                        <input type="text" name="species" id="species" required
                               class="w-full border rounded p-2 text-black">
                    </div>

                    {{-- Info --}}
                    <div class="text-sm text-gray-700 dark:text-gray-300">
                    Nama spesies (misal: Ficus benjamina)
                    </div>

                    <div>
                        <label for="description" class="block font-medium">Deskripsi</label>
                        <textarea name="description" id="description" rows="3"
                                  class="w-full border rounded p-2 text-black"></textarea>
                    </div>

                    {{-- Info --}}
                    <div class="text-sm text-gray-700 dark:text-gray-300">
                    Tuliskan deskripsi tumbuhan secara lengkap, termasuk ciri fisik, ukuran, warna, dan habitat
                    </div>

                    <div>
                        <label for="photo" class="block font-medium">Foto</label>
                        <input type="file" name="photo" id="photo" accept="image/*" class="w-full">
                    </div>

                    {{-- Info --}}
                    <div class="text-sm text-gray-700 dark:text-gray-300">
                    Silakan unggah foto spesies (format PNG, JPG, atau JPEG)
                    </div>

                    {{-- Tombol ambil lokasi --}}
                    <div class="flex items-center gap-3">
                        <button type="button" id="btnGeo"
                                class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                            Ambil Lokasi
                        </button>
                        <span id="geoStatus" class="text-sm text-gray-600 dark:text-gray-300"></span>
                    </div>

                    {{-- Info --}}
                    <div class="text-sm text-gray-700 dark:text-gray-300">
                    Lokasi tidak diambil otomatis. Klik <b>Ambil Lokasi</b> untuk mengisi koordinat & nama daerah
                    </div>

                    {{-- Field lokasi (diisi setelah klik) --}}
                    <div>
                        <label for="latitude" class="block font-medium">Latitude</label>
                        <input type="text" name="latitude" id="latitude" required
                               placeholder="Klik Ambil Lokasi"
                               class="w-full border rounded p-2 text-black" readonly>
                    </div>

                    <div>
                        <label for="longitude" class="block font-medium">Longitude</label>
                        <input type="text" name="longitude" id="longitude" required
                               placeholder="Klik Ambil Lokasi"
                               class="w-full border rounded p-2 text-black" readonly>
                    </div>

                    <div>
                        <label for="location_name" class="block font-medium">Lokasi (Nama Daerah)</label>
                        <input type="text" name="location_name" id="location_name"
                               placeholder="Klik Ambil Lokasi"
                               class="w-full border rounded p-2 text-black" readonly>
                    </div>

                    <div>
                        <label for="ai_model" class="block font-medium">Pilih Model AI</label>
                        <select name="ai_model" id="ai_model" class="w-full border rounded p-2 text-black">
                            <option value="">-- Pilih Model --</option>
                            <option value="Hoya">Hoya</option>
                            <option value="Cabai">Cabai</option>
                            <option value="Kayu">Kayu</option>
                            <option value="Plankton">Plankton</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Simpan
                    </button>
                </form>

                {{-- Script Geolocation + Reverse Geocoding on click --}}
                <script>
                (function () {
                    const btn = document.getElementById('btnGeo');
                    const statusEl = document.getElementById('geoStatus');
                    const latEl = document.getElementById('latitude');
                    const lonEl = document.getElementById('longitude');
                    const nameEl = document.getElementById('location_name');

                    function setStatus(msg) { statusEl.textContent = msg; }

                    async function reverseGeocode(lat, lon) {
                        try {
                            const url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`;
                            const res = await fetch(url, {
                                headers: { 'Accept': 'application/json' }
                            });
                            if (!res.ok) throw new Error('Reverse geocoding gagal');
                            const data = await res.json();
                            return data && data.display_name ? data.display_name : '';
                        } catch (e) {
                            return '';
                        }
                    }

                    function onSuccess(pos) {
                        const lat = pos.coords.latitude;
                        const lon = pos.coords.longitude;
                        latEl.value = lat;
                        lonEl.value = lon;

                        reverseGeocode(lat, lon).then(name => {
                            nameEl.value = name || '';
                            setStatus('Lokasi berhasil diambil.');
                            btn.disabled = false;
                            btn.textContent = 'Ambil Lokasi Lagi';
                        });
                    }

                    function onError(err) {
                        setStatus('Gagal mengambil lokasi: ' + err.message);
                        btn.disabled = false;
                        btn.textContent = 'Ambil Lokasi';
                    }

                    btn.addEventListener('click', function () {
                        if (!navigator.geolocation) {
                            setStatus('Geolocation tidak didukung browser ini.');
                            return;
                        }
                        btn.disabled = true;
                        setStatus('Mengambil lokasi...');
                        btn.textContent = 'Mengambil...';

                        navigator.geolocation.getCurrentPosition(onSuccess, onError, {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        });
                    });
                })();
                </script>

                <div class="text-xs text-gray-500 dark:text-gray-400">
                    Catatan: Geolocation bekerja di <code>localhost</code> atau situs HTTPS. Jika diminta izin lokasi oleh browser, pilih <b>Allow/Izinkan</b>.
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
