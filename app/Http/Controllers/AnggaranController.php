<?php

namespace App\Http\Controllers;

use App\Models\Anggaran;
use Illuminate\Http\Request;

class AnggaranController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'        => 'required|date',
            'total_anggaran' => 'required|numeric',
            'sumber_dana'    => 'required',
        ]);

        Anggaran::create($request->all());

        return back()->with('success', 'Data anggaran berhasil disimpan!');
    }

    public function destroy($id)
    {
        $anggaran = Anggaran::findOrFail($id);
        $anggaran->delete();

        return back()->with('success', 'Data anggaran berhasil dihapus!');
    }
}