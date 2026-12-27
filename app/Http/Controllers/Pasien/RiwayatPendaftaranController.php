<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\Periksa;
use Illuminate\Support\Facades\Auth;

class RiwayatPendaftaranController extends Controller
{
    public function index()
    {
        $riwayatPendaftaran = DaftarPoli::with([
            'jadwalPeriksa.dokter.poli',
            'periksas'
        ])
            ->where('id_pasien', Auth::id())
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view(
            'pasien.riwayat.index',
            compact('riwayatPendaftaran')
        );
    }

    public function show($id)
    {
        $periksa = Periksa::with([
            'daftarPoli.pasien',
            'daftarPoli.jadwalPeriksa.dokter.poli',
            'detailPeriksas.obat'
        ])
            ->whereHas('daftarPoli', function ($query) {
                $query->where('id_pasien', Auth::id());
            })
            ->findOrFail($id);

        return view(
            'pasien.riwayat.show',
            compact('periksa')
        );
    }
}