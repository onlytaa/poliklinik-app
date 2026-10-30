
<x-layouts.app title="Jadwal Periksa">
    <div class="p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Jadwal Periksa
                </h1>
                <p class="text-gray-500 mt-1">
                    Kelola jadwal praktik Anda.
                </p>
            </div>

            <a href="{{ route('jadwal-periksa.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                + Tambah Jadwal
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-100 p-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 p-3 text-red-800">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-x-auto rounded-lg bg-white shadow">
            <table class="w-full text-left text-sm text-gray-700">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Hari</th>
                        <th class="px-4 py-3">Jam Mulai</th>
                        <th class="px-4 py-3">Jam Selesai</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($jadwalPeriksas as $jadwal)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $jadwal->hari }}
                            </td>

                            <td class="px-4 py-3">
                                {{ substr($jadwal->jam_mulai, 0, 5) }}
                            </td>

                            <td class="px-4 py-3">
                                {{ substr($jadwal->jam_selesai, 0, 5) }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-gray-700">
                                    Terdaftar
                                </span>
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('jadwal-periksa.edit', $jadwal->id) }}"
                                       class="font-medium text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('jadwal-periksa.destroy', $jadwal->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="font-medium text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                Belum ada jadwal periksa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>
