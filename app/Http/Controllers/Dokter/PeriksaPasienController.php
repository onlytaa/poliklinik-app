<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    // Menampilkan daftar pasien
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with([
            'pasien',
            'jadwalPeriksa',
            'periksas'
        ])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view(
            'dokter.periksa-pasien.index',
            compact('daftarPasien')
        );
    }

    // Menampilkan form pemeriksaan
    public function create($id)
    {
        DaftarPoli::whereHas('jadwalPeriksa', function ($query) {
            $query->where('id_dokter', Auth::id());
        })->findOrFail($id);

        // Hanya menampilkan obat yang masih tersedia
        $obats = Obat::where('stok', '>', 0)
            ->orderBy('nama_obat', 'asc')
            ->get();

        return view(
            'dokter.periksa-pasien.create',
            compact('obats', 'id')
        );
    }

    // Menyimpan hasil pemeriksaan
    public function store(Request $request)
    {
        // Validasi input utama
        $request->validate([
            'id_daftar_poli' => 'required|integer|exists:daftar_poli,id',
            'obat_json' => 'required|json',
            'catatan' => 'nullable|string',
        ], [
            'obat_json.required' => 'Silakan pilih obat.',
            'obat_json.json' => 'Format data obat tidak valid.',
        ]);

        // Mengubah JSON menjadi array
        $daftarObat = json_decode($request->obat_json, true);

        // Validasi detail obat
        $validator = Validator::make([
            'obat' => $daftarObat,
        ], [
            'obat' => 'required|array|min:1',
            'obat.*.id_obat' => 'required|integer|distinct|exists:obat,id',
            'obat.*.jumlah' => 'required|integer|min:1|max:4294967295',
        ], [
            'obat.required' => 'Minimal pilih satu obat.',
            'obat.min' => 'Minimal pilih satu obat.',
            'obat.*.id_obat.exists' => 'Obat tidak ditemukan.',
            'obat.*.id_obat.distinct' => 'Terdapat data obat yang duplikat.',
            'obat.*.jumlah.required' => 'Jumlah obat wajib diisi.',
            'obat.*.jumlah.integer' => 'Jumlah obat harus berupa bilangan bulat.',
            'obat.*.jumlah.min' => 'Jumlah obat minimal 1.',
        ]);

        if ($validator->fails()) {
            throw ValidationException::withMessages([
                'obat_json' => $validator->errors()->first(),
            ]);
        }

        // Mengurutkan obat agar penguncian data konsisten
        $daftarObat = collect($daftarObat)
            ->sortBy(fn ($item) => (int) $item['id_obat'])
            ->values()
            ->all();

        // Menyimpan pemeriksaan, detail obat, dan pengurangan stok
        DB::transaction(function () use ($request, $daftarObat) {

            // Memastikan pasien terdaftar pada jadwal dokter
            $pendaftaran = DaftarPoli::whereHas(
                'jadwalPeriksa',
                function ($query) {
                    $query->where('id_dokter', Auth::id());
                }
            )
                ->lockForUpdate()
                ->findOrFail($request->id_daftar_poli);

            // Mencegah pemeriksaan tersimpan dua kali
            if ($pendaftaran->periksas()->exists()) {
                throw ValidationException::withMessages([
                    'obat_json' => 'Pasien ini sudah diperiksa.',
                ]);
            }

            $biayaPelayanan = 150000;
            $totalBiayaObat = 0;
            $detailObat = [];

            // Menghitung biaya dan memeriksa ketersediaan obat
            foreach ($daftarObat as $item) {

                // Mengunci data obat selama transaksi
                $obat = Obat::lockForUpdate()
                    ->findOrFail($item['id_obat']);

                $jumlah = (int) $item['jumlah'];
                $hargaSatuan = (int) $obat->harga;

                // Memastikan stok mencukupi
                if ($obat->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'obat_json' => 'Jumlah ' . $obat->nama_obat .
                            ' yang tersedia tidak mencukupi.',
                    ]);
                }

                // Memastikan harga obat valid
                if ($hargaSatuan < 0) {
                    throw ValidationException::withMessages([
                        'obat_json' => 'Harga obat tidak valid.',
                    ]);
                }

                $subtotal = $jumlah * $hargaSatuan;

                $totalBiayaObat += $subtotal;

                // Memastikan biaya tidak melebihi batas database
                if ($totalBiayaObat > 2147483647 - $biayaPelayanan) {
                    throw ValidationException::withMessages([
                        'obat_json' => 'Total biaya pemeriksaan melebihi batas maksimum.',
                    ]);
                }

                // Menyiapkan detail obat
                $detailObat[] = [
                    'id_obat' => $obat->id,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                ];
            }

            // Menghitung total biaya pemeriksaan
            $totalBiayaPeriksa = $totalBiayaObat + $biayaPelayanan;

            // Menyimpan pemeriksaan
            $periksa = Periksa::create([
                'id_daftar_poli' => $pendaftaran->id,
                'tgl_periksa' => now(),
                'catatan' => $request->catatan,
                'biaya_periksa' => $totalBiayaPeriksa,
            ]);

            // Menyimpan detail obat dan mengurangi stok
            foreach ($detailObat as $item) {

                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $item['id_obat'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                ]);

                // Mengurangi stok sesuai jumlah yang diresepkan
                Obat::where('id', $item['id_obat'])
                    ->decrement('stok', $item['jumlah']);
            }
        }, 3);

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan.');
    }
}