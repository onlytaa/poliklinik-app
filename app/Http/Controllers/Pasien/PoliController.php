<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Carbon\Carbon;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();

        $polis = Poli::all();

        $jadwals = JadwalPeriksa::with('dokter')
            ->whereHas('dokter')
            ->get();

        return view('pasien.daftar', compact(
            'user',
            'polis',
            'jadwals'
        ));
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'tanggal_jadwal' => 'required|date|after_or_equal:today',
            'keluhan' => 'required|string',
            'id_pasien' => 'required|exists:users,id',
        ]);

        // Pastikan jadwal sesuai dengan poli pilihan
        $jadwal = JadwalPeriksa::with('dokter')
            ->findOrFail($request->id_jadwal);

        if (
            !$jadwal->dokter ||
            (int) $jadwal->dokter->id_poli !== (int) $request->id_poli
        ) {
            return back()
                ->withErrors([
                    'id_jadwal' => 'Jadwal tidak sesuai dengan poli yang dipilih.'
                ])
                ->withInput();
        }
        $hariPilihan = Carbon::parse($request->tanggal_jadwal)
            ->locale('id')
            ->isoFormat('dddd');

        if ($hariPilihan !== $jadwal->hari) {
            return back()
                ->withErrors([
                    'tanggal_jadwal' => 'Tanggal harus sesuai dengan hari praktik dokter.'
                ])
                ->withInput();
}
         $jumlahSudahDaftar = DaftarPoli::where(
            'id_jadwal',
            $request->id_jadwal
        )->whereDate(
            'tanggal_jadwal',
            $request->tanggal_jadwal
        )->max('no_antrian') ?? 0;

        DaftarPoli::create([
            'id_pasien' => Auth::id(),
            'id_jadwal' => $request->id_jadwal,
            'tanggal_jadwal' => $request->tanggal_jadwal,
            'keluhan' => $request->keluhan,
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()
            ->back()
            ->with('message', 'Berhasil Mendaftar ke Poli')
            ->with('type', 'success');
    }
}
