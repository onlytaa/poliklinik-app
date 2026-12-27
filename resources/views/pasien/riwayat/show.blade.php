<x-layouts.app title="Detail Pemeriksaan">

    @php
        $biayaPelayanan = 150000;
        $totalBiayaObat = $periksa->biaya_periksa - $biayaPelayanan;
    @endphp

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">

        <a href="{{ route('pasien.riwayat.index') }}"
            class="inline-flex items-center justify-center w-9 h-9
                   rounded-lg bg-slate-100 text-slate-500
                   hover:bg-slate-200 transition">

            <i class="fas fa-arrow-left text-sm"></i>

        </a>

        <h2 class="text-2xl font-bold text-slate-800">
            Detail Pemeriksaan
        </h2>

    </div>

    <div class="w-full flex flex-col gap-5">

        {{-- Informasi Pemeriksaan --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">

                <div class="px-6 py-4 border-b border-slate-200"
                    style="border-bottom: 1px solid #e2e8f0;">

                    <h3 class="font-bold text-slate-800">
                        Informasi Pemeriksaan
                    </h3>

                </div>

                <div class="px-6 py-5 flex flex-col gap-3 text-sm">

                    {{-- Nama Pasien --}}
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">
                            Nama Pasien
                        </span>

                        <span class="text-slate-800 font-semibold">
                            {{ $periksa->daftarPoli?->pasien?->nama ?? '-' }}
                        </span>
                    </div>

                    {{-- Nomor Rekam Medis --}}
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">
                            Nomor Rekam Medis
                        </span>

                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli?->pasien?->no_rm ?? '-' }}
                        </span>
                    </div>

                    {{-- Nama Poli --}}
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">
                            Nama Poli
                        </span>

                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli?->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-' }}
                        </span>
                    </div>

                    {{-- Nama Dokter --}}
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">
                            Nama Dokter
                        </span>

                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli?->jadwalPeriksa?->dokter?->nama ?? '-' }}
                        </span>
                    </div>

                    {{-- Tanggal Pemeriksaan --}}
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">
                            Tanggal Pemeriksaan
                        </span>

                        <span class="text-slate-800">
                            {{ $periksa->tgl_periksa
                                ? \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i')
                                : '-' }}
                        </span>
                    </div>

                    {{-- Nomor Antrean --}}
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">
                            Nomor Antrean
                        </span>

                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli?->no_antrian ?? '-' }}
                        </span>
                    </div>

                    {{-- Keluhan --}}
                    <div class="flex gap-2">
                        <span class="w-44 text-slate-500 font-medium">
                            Keluhan
                        </span>

                        <span class="text-slate-800">
                            {{ $periksa->daftarPoli?->keluhan ?? '-' }}
                        </span>
                    </div>

                </div>

            </div>
        </div>

        {{-- Catatan Dokter --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">

                <div class="px-6 py-4 border-b border-slate-200"
                    style="border-bottom: 1px solid #e2e8f0;">

                    <h3 class="font-bold text-slate-800">
                        Catatan Dokter
                    </h3>

                </div>

                <div class="px-6 py-5 text-sm text-slate-600 whitespace-pre-line">
                    {{ $periksa->catatan ?: 'Tidak ada catatan dokter.' }}
                </div>

            </div>
        </div>

        {{-- Obat yang Diresepkan --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">

                <div class="px-6 py-4 border-b border-slate-200"
                    style="border-bottom: 1px solid #e2e8f0;">

                    <h3 class="font-bold text-slate-800">
                        Obat yang Diresepkan
                    </h3>

                </div>

                <div class="overflow-x-auto">

                    <table class="table table-zebra w-full">

                        <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">

                            <tr>
                                <th class="px-6 py-4">No</th>
                                <th class="px-6 py-4">Nama Obat</th>
                                <th class="px-6 py-4">Kemasan</th>
                                <th class="px-6 py-4 text-center">Jumlah</th>
                                <th class="px-6 py-4 text-right">Harga Satuan</th>
                                <th class="px-6 py-4 text-right">Subtotal</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse ($periksa->detailPeriksas as $detail)

                                <tr class="hover:bg-slate-50 transition">

                                    {{-- Nomor --}}
                                    <td class="px-6 py-4 text-slate-500">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- Nama Obat --}}
                                    <td class="px-6 py-4 font-semibold text-slate-800">
                                        {{ $detail->obat?->nama_obat ?? '-' }}
                                    </td>

                                    {{-- Kemasan --}}
                                    <td class="px-6 py-4 text-slate-500">
                                        {{ $detail->obat?->kemasan ?? '-' }}
                                    </td>

                                    {{-- Jumlah --}}
                                    <td class="px-6 py-4 text-center font-semibold text-slate-700">
                                        {{ $detail->jumlah !== null
                                            ? '×' . $detail->jumlah
                                            : '-' }}
                                    </td>

                                    {{-- Harga Satuan --}}
                                    <td class="px-6 py-4 text-right text-slate-600 whitespace-nowrap">

                                        @if ($detail->harga_satuan !== null)

                                            Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}

                                        @else

                                            -

                                        @endif

                                    </td>

                                    {{-- Subtotal --}}
                                    <td class="px-6 py-4 text-right font-semibold text-slate-800 whitespace-nowrap">

                                        @if ($detail->jumlah !== null && $detail->harga_satuan !== null)

                                            Rp {{ number_format(
                                                $detail->jumlah * $detail->harga_satuan,
                                                0, ',', '.'
                                            ) }}

                                        @else

                                            -

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="px-6 py-5 text-center text-sm text-slate-400">
                                        Tidak ada obat yang diberikan.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- Keterangan Pemeriksaan Lama --}}
                @if ($periksa->detailPeriksas->contains(fn ($detail) =>
                    $detail->jumlah === null || $detail->harga_satuan === null))

                    <div class="px-6 py-3 text-xs text-slate-500 border-t border-slate-200">
                        Jumlah dan harga satuan pada pemeriksaan lama
                        belum tercatat dalam sistem.
                    </div>

                @endif

            </div>
        </div>

        {{-- Rincian Biaya --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">

                <div class="px-6 py-4 border-b border-slate-200"
                    style="border-bottom: 1px solid #e2e8f0;">

                    <h3 class="font-bold text-slate-800">
                        Rincian Biaya
                    </h3>

                </div>

                <div class="px-6 py-5">

                    {{-- Total Biaya Obat --}}
                    <div class="mb-3"
                        style="display: flex; justify-content: space-between; align-items: center; gap: 16px;">

                        <span class="text-sm text-slate-600">
                            Total Biaya Obat
                        </span>

                        <span class="font-semibold text-slate-700 whitespace-nowrap">
                            Rp {{ number_format($totalBiayaObat, 0, ',', '.') }}
                        </span>

                    </div>

                    {{-- Biaya Pelayanan --}}
                    <div class="mb-4"
                        style="display: flex; justify-content: space-between; align-items: center; gap: 16px;">

                        <span class="text-sm text-slate-600">
                            Biaya Pelayanan
                        </span>

                        <span class="font-semibold text-slate-700 whitespace-nowrap">
                            Rp {{ number_format($biayaPelayanan, 0, ',', '.') }}
                        </span>

                    </div>

                    {{-- Total Biaya Pemeriksaan --}}
                    <div class="pt-4 border-t border-slate-200"
                        style="border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; width: 100%; gap: 16px;">

                        <span class="font-bold text-slate-700">
                            Total Biaya Pemeriksaan
                        </span>

                        <span class="text-2xl font-bold text-[#2d4499] whitespace-nowrap">
                            Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
                        </span>

                    </div>

                </div>

            </div>
        </div>

    </div>

</x-layouts.app>