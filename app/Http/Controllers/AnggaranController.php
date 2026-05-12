<?php

namespace App\Http\Controllers;

use App\Models\Anggaran;
use Illuminate\Http\Request;

class AnggaranController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'tanggal'      => 'required|date',
        'menu_id'      => 'required|exists:menus,id',
        'jumlah_siswa' => 'required|integer|min:1',
        'total_harga'  => 'required|numeric|min:0', // Ini menangkap dari input id="totalHargaAsli"
        'sumber_dana'  => 'required|string',
    ]);

    Anggaran::create([
        'tanggal'      => $request->tanggal,
        'menu_id'      => $request->menu_id,
        'jumlah_siswa' => $request->jumlah_siswa,
        'total_harga'  => $request->total_harga, 
        'sumber_dana'  => $request->sumber_dana,
    ]);

    return redirect()->back()->with('success', 'Laporan anggaran berhasil disimpan!');
}

    public function destroy($id)
    {
        $anggaran = Anggaran::findOrFail($id);
        $anggaran->delete();

        return back()->with('success', 'Data anggaran berhasil dihapus!');
    }
}