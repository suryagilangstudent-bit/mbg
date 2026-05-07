<?php

namespace App\Http\Controllers;

use App\Models\Menu; // Pastikan Model Menu sudah ada
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Fungsi untuk menyimpan data menu baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_menu' => 'required',
            'kalori'    => 'required|numeric',
            'harga'     => 'required|numeric',
        ]);

        // Simpan ke database
        Menu::create([
            'nama_menu' => $request->nama_menu,
            'kalori'    => $request->kalori,
            'harga'     => $request->harga,
            'deskripsi' => $request->deskripsi,
        ]);

        return back()->with('success', 'Menu berhasil ditambahkan!');
    }

    // Fungsi untuk menghapus data menu
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return back()->with('success', 'Menu berhasil dihapus!');
    }
}