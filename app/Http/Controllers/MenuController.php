<?php

namespace App\Http\Controllers;

use App\Models\Menu; // Pastikan Model Menu sudah ada
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Fungsi untuk menampilkan dashboard (Opsional, jika ingin memanggil data lewat Controller)
    public function index() {
    $menus = Menu::all();
    // Menggunakan with('menu') agar data menu pembeli anggaran ikut terbawa
    $anggarans = Anggaran::with('menu')->latest()->get(); 

    return view('welcome', compact('menus', 'anggarans'));
}

    // Fungsi untuk menyimpan data menu baru (Sudah ditambahkan Protein)

public function store(Request $request)
{
    // 1. Validasi Input dari Form
    $request->validate([
        'nama_menu'   => 'required|string|max:255',
        'kalori'      => 'required|numeric|min:0',
        'protein'     => 'required|numeric|min:0',
        'karbohidrat' => 'required|numeric|min:0',
        'lemak'       => 'required|numeric|min:0',
        'harga'       => 'required|numeric|min:0',
    ]);

    // 2. Simpan ke Database
    Menu::create([
        'nama_menu'   => $request->nama_menu,
        'kalori'      => $request->kalori,
        'protein'     => $request->protein,
        'karbohidrat' => $request->karbohidrat,
        'lemak'       => $request->lemak,
        'harga'       => $request->harga,
    ]);

    // 3. Kembali ke halaman dashboard dengan pesan sukses
    return redirect()->back()->with('success', 'Menu baru berhasil ditambahkan!');
}

    // Fungsi untuk menghapus data menu
    public function destroy($id)
    {
        // Cari data berdasarkan ID, jika tidak ketemu langsung gagalkan (404)
        $menu = Menu::findOrFail($id);
        
        // Proses hapus
        $menu->delete();

        return back()->with('success', 'Menu berhasil dihapus!');
    }
}