<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\JadwalPeriksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class JadwalPeriksaController extends Controller
{
    /**
     * Menampilkan jadwal milik dokter yang login.
     */
    public function index()
    {
        $jadwalPeriksas = JadwalPeriksa::where(
            'id_dokter',
            Auth::id()
        )->orderBy('id', 'desc')->get();

        return view(
            'dokter.jadwal-periksa.index',
            compact('jadwalPeriksas')
        );
    }

    /**
     * Menampilkan form tambah jadwal.
     */
    public function create()
    {
        return view('dokter.jadwal-periksa.create');
    }

    /**
     * Menyimpan jadwal baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'hari' => [
                'required',
                Rule::in([
                    'Senin',
                    'Selasa',
                    'Rabu',
                    'Kamis',
                    'Jumat',
                    'Sabtu',
                    'Minggu',
                ]),
            ],
            'jam_mulai' => [
                'required',
                'date_format:H:i',
            ],
            'jam_selesai' => [
                'required',
                'date_format:H:i',
                'after:jam_mulai',
            ],
        ], [
            'hari.required' => 'Hari wajib dipilih.',
            'hari.in' => 'Pilihan hari tidak valid.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $validated['id_dokter'] = Auth::id();

        JadwalPeriksa::create($validated);

        return redirect()
            ->route('jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit jadwal milik dokter.
     */
    public function edit(string $id)
    {
        $jadwalPeriksa = JadwalPeriksa::where(
            'id_dokter',
            Auth::id()
        )->findOrFail($id);

        return view(
            'dokter.jadwal-periksa.edit',
            compact('jadwalPeriksa')
        );
    }

    /**
     * Memperbarui jadwal.
     */
    public function update(Request $request, string $id)
    {
        $jadwalPeriksa = JadwalPeriksa::where(
            'id_dokter',
            Auth::id()
        )->findOrFail($id);

        $validated = $request->validate([
            'hari' => [
                'required',
                Rule::in([
                    'Senin',
                    'Selasa',
                    'Rabu',
                    'Kamis',
                    'Jumat',
                    'Sabtu',
                    'Minggu',
                ]),
            ],
            'jam_mulai' => [
                'required',
                'date_format:H:i',
            ],
            'jam_selesai' => [
                'required',
                'date_format:H:i',
                'after:jam_mulai',
            ],
        ], [
            'hari.required' => 'Hari wajib dipilih.',
            'hari.in' => 'Pilihan hari tidak valid.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $jadwalPeriksa->update($validated);

        return redirect()
            ->route('jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal milik dokter.
     */
    public function destroy(string $id)
    {
        $jadwalPeriksa = JadwalPeriksa::where(
            'id_dokter',
            Auth::id()
        )->findOrFail($id);

        $jadwalPeriksa->delete();

        return redirect()
            ->route('jadwal-periksa.index')
            ->with('success', 'Jadwal periksa berhasil dihapus.');
    }
}
