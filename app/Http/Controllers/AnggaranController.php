<?php

namespace App\Http\Controllers;

use App\Models\Anggaran; // Pastikan Model Anggaran sudah dibuat
use App\Models\Menu;     // Dipanggil untuk mengambil relasi harga porsi menu
use Illuminate\Http\Request;

class AnggaranController extends Controller
{
    // 1. Tampilkan Halaman Kelola Anggaran
    public function index()
    {
        // Mengambil data anggaran beserta data menu terkait (Eager Loading)
        $anggarans = Anggaran::with('menu')->orderBy('tanggal', 'desc')->get();
        
        // Mengambil data menu untuk dipasang pada dropdown select modal tambah/edit
        $menus = Menu::all();

        return view('admin.anggaran', compact('anggarans', 'menus'));
    }

    // 2. Simpan Catatan Anggaran Baru (Perhitungan Otomatis)
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'menu_id' => 'required|exists:menus,id',
            'jumlah_siswa' => 'required|numeric|min:1',
            'sumber_dana' => 'required|string|max:255',
        ]);

        // AMBIL DATA MENU UNTUK TAHU HARGANYA
        $menu = Menu::findOrFail($request->menu_id);

        // HITUNG OTOMATIS: HARGA PORSI x JUMLAH SISWA
        $total_harga = $menu->harga * $request->jumlah_siswa;

        // SIMPAN KE DATABASE
        Anggaran::create([
            'tanggal' => $request->tanggal,
            'menu_id' => $request->menu_id,
            'jumlah_siswa' => $request->jumlah_siswa,
            'total_harga' => $total_harga, // Hasil hitungan otomatis masuk sini
            'sumber_dana' => $request->sumber_dana,
        ]);

        return redirect()->route('anggaran.index')->with('success', 'Catatan alokasi anggaran harian berhasil disimpan!');
    }

    // 3. Ubah / Update Rincian Anggaran
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'menu_id' => 'required|exists:menus,id',
            'jumlah_siswa' => 'required|numeric|min:1',
            'sumber_dana' => 'required|string|max:255',
        ]);

        $anggaran = Anggaran::findOrFail($id);
        $menu = Menu::findOrFail($request->menu_id);

        // HITUNG KEMBALI TOTAL HARGA JIKA ADA PERUBAHAN MENU ATAU KUOTA SISWA
        $total_harga = $menu->harga * $request->jumlah_siswa;

        $anggaran->update([
            'tanggal' => $request->tanggal,
            'menu_id' => $request->menu_id,
            'jumlah_siswa' => $request->jumlah_siswa,
            'total_harga' => $total_harga,
            'sumber_dana' => $request->sumber_dana,
        ]);

        return redirect()->route('anggaran.index')->with('success', 'Data rincian anggaran berhasil diperbarui!');
    }

    // 4. Hapus Data Catatan Anggaran
    public function destroy($id)
    {
        $anggaran = Anggaran::findOrFail($id);
        $anggaran->delete();

        return redirect()->route('anggaran.index')->with('success', 'Data catatan anggaran berhasil dihapus!');
    }
}