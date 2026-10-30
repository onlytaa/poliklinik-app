
<x-layouts.app title="Edit Jadwal Periksa">
    <div class="p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">
                Edit Jadwal Periksa
            </h1>
            <p class="mt-1 text-gray-500">
                Perbarui hari dan jam praktik dokter.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 p-4 text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="max-w-2xl rounded-lg bg-white p-6 shadow">
            <form action="{{ route('jadwal-periksa.update', $jadwalPeriksa->id) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-5">
                    <label for="hari"
                           class="mb-2 block font-medium text-gray-700">
                        Hari Praktik
                    </label>

                    <select id="hari"
                            name="hari"
                            required
                            class="w-full rounded-lg border border-gray-300 p-3 focus:border-blue-500 focus:outline-none">
                        @foreach ([
                            'Senin', 'Selasa', 'Rabu', 'Kamis',
                            'Jumat', 'Sabtu', 'Minggu'
                        ] as $hari)
                            <option value="{{ $hari }}"
                                {{ old('hari', $jadwalPeriksa->hari) === $hari ? 'selected' : '' }}>
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>

                    @error('hari')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label for="jam_mulai"
                           class="mb-2 block font-medium text-gray-700">
                        Jam Mulai
                    </label>

                    <input type="time"
                           id="jam_mulai"
                           name="jam_mulai"
                           value="{{ old('jam_mulai', substr($jadwalPeriksa->jam_mulai, 0, 5)) }}"
                           required
                           class="w-full rounded-lg border border-gray-300 p-3 focus:border-blue-500 focus:outline-none">

                    @error('jam_mulai')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="jam_selesai"
                           class="mb-2 block font-medium text-gray-700">
                        Jam Selesai
                    </label>

                    <input type="time"
                           id="jam_selesai"
                           name="jam_selesai"
                           value="{{ old('jam_selesai', substr($jadwalPeriksa->jam_selesai, 0, 5)) }}"
                           required
                           class="w-full rounded-lg border border-gray-300 p-3 focus:border-blue-500 focus:outline-none">

                    @error('jam_selesai')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('jadwal-periksa.index') }}"
                       class="rounded-lg bg-gray-200 px-5 py-2 text-gray-700 hover:bg-gray-300">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
