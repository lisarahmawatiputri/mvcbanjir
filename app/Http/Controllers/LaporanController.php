<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menampilkan daftar semua laporan
     */
    public function index()
    {
        $laporans = Laporan::all(); // atau select kolom tertentu kalau mau lebih ringan
        return view('laporan.index', compact('laporans'));
    }

    /**
     * Menampilkan form untuk menambah laporan baru
     */
    public function create()
    {
        return view('laporan.create');
    }

    /**
     * Menyimpan laporan baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelapor'     => 'required|string|max:255',
            'daerah'           => 'required|string|max:255',
            'waktu_kejadian'   => 'required|date', // wajib dan harus format tanggal/jam
            'status'           => 'required|in:Active,Pending,Resolved',
        ]);

        Laporan::create($validated);

        return redirect()->route('laporan.index')
                         ->with('success', 'Laporan berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit dengan data laporan yang sudah ada
     */
    public function edit(Laporan $laporan)
    {
        return view('laporan.edit', compact('laporan'));
    }

    /**
     * Memperbarui data laporan yang sudah ada
     */
    public function update(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'nama_pelapor'     => 'required|string|max:255',
            'daerah'           => 'required|string|max:255',
            'waktu_kejadian'   => 'required|date',
            'status'           => 'required|in:Active,Pending,Resolved',
        ]);

        $laporan->update($validated);

        return redirect()->route('laporan.index')
                         ->with('success', 'Laporan berhasil diupdate!');
    }

    /**
     * Menghapus laporan (opsional, kalau mau aktifkan tombol hapus)
     */
    public function destroy(Laporan $laporan)
    {
        $laporan->delete();

        return redirect()->route('laporan.index')
                         ->with('success', 'Laporan berhasil dihapus!');
    }
}