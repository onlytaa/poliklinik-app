<x-layouts.app title="Riwayat Pendaftaran Poli">

    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">
            Riwayat Pendaftaran Poli
        </h1>

        <div class="card bg-base-100 shadow-md">
            <div class="card-body">

                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Poli</th>
                                <th>Nama Dokter</th>
                                <th>Tanggal Jadwal</th>
                                <th>Nomor Antrean</th>
                                <th>Status Pemeriksaan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($riwayatPendaftaran as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $item->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->jadwalPeriksa?->dokter?->nama ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->tanggal_jadwal
                                            ? \Carbon\Carbon::parse($item->tanggal_jadwal)->format('d/m/Y')
                                            : '-' }}
                                    </td>

                                    <td>{{ $item->no_antrian }}</td>

                                    <td>
                                        @if ($item->periksas->isNotEmpty())
                                            <span class="badge badge-success">
                                                Sudah Diperiksa
                                            </span>
                                        @else
                                            <span class="badge badge-warning">
                                                Belum Diperiksa
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($item->periksas->isNotEmpty())
                                            <a href="{{ route('pasien.riwayat.show', $item->periksas->sortByDesc('id')->first()->id) }}"
                                               class="btn btn-primary btn-sm">
                                                Detail
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-6">
                                        Belum ada riwayat pendaftaran poli.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

</x-layouts.app>