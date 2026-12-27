<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\ObatExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    // Menampilkan daftar obat
    public function index()
    {
        $obat = Obat::orderBy('nama_obat', 'asc')->get();

        return view('admin.obat.index', compact('obat'));
    }

    // Menampilkan form tambah obat
    public function create()
    {
        return view('admin.obat.create');
    }

    // Menyimpan data obat baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan'   => 'required|string|max:100',
            'stok'      => 'required|integer|min:0|max:4294967295',
            'harga'     => 'required|numeric|min:0',
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'kemasan.required'   => 'Kemasan wajib diisi.',
            'stok.required'      => 'Stok obat wajib diisi.',
            'stok.integer'       => 'Stok harus berupa bilangan bulat.',
            'stok.min'           => 'Stok tidak boleh kurang dari 0.',
            'stok.max'           => 'Jumlah stok melebihi batas maksimum.',
            'harga.required'     => 'Harga obat wajib diisi.',
            'harga.numeric'      => 'Harga harus berupa angka.',
            'harga.min'          => 'Harga tidak boleh kurang dari 0.',
        ]);

        Obat::create($validated);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    // Menampilkan form edit obat
    public function edit(Obat $obat)
    {
        return view('admin.obat.edit', compact('obat'));
    }

    // Memperbarui data obat
    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan'   => 'required|string|max:100',
            'stok'      => 'required|integer|min:0|max:4294967295',
            'harga'     => 'required|numeric|min:0',
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'kemasan.required'   => 'Kemasan wajib diisi.',
            'stok.required'      => 'Stok obat wajib diisi.',
            'stok.integer'       => 'Stok harus berupa bilangan bulat.',
            'stok.min'           => 'Stok tidak boleh kurang dari 0.',
            'stok.max'           => 'Jumlah stok melebihi batas maksimum.',
            'harga.required'     => 'Harga obat wajib diisi.',
            'harga.numeric'      => 'Harga harus berupa angka.',
            'harga.min'          => 'Harga tidak boleh kurang dari 0.',
        ]);

        $obat->update($validated);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    // Menghapus data obat
    public function destroy(Obat $obat)
    {
        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }

        // Export Excel Data Obat
    public function exportExcel()
    {
        return Excel::download(new ObatExport(), 'data-obat.xlsx');
    }

    // Export PDF Data Obat
    public function exportPdf()
    {
        $obat = Obat::orderBy('nama_obat', 'asc')->get();

        $pdf = Pdf::loadView('admin.obat.pdf', compact('obat'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('data-obat.pdf');
    }
}