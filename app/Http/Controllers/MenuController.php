<?php

namespace App\Http\Controllers;

use App\Models\Menu; // Pastikan Model Menu sudah dibuat
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // 1. Tampilkan Halaman Kelola Menu
    public function index()
    {
        // Mengambil semua data menu dari database
        $menus = Menu::all();
        return view('admin.menu', compact('menus'));
    }

    // 2. Simpan Data Menu Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kalori' => 'required|numeric',
            'protein' => 'required|numeric',
            'karbohidrat' => 'required|numeric',
            'lemak' => 'required|numeric',
            'harga' => 'required|numeric',
        ]);

        Menu::create($request->all());

        return redirect()->route('menu.index')->with('success', 'Menu makanan baru berhasil ditambahkan!');
    }

    // 3. Ubah / Update Data Menu
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kalori' => 'required|numeric',
            'protein' => 'required|numeric',
            'karbohidrat' => 'required|numeric',
            'lemak' => 'required|numeric',
            'harga' => 'required|numeric',
        ]);

        $menu = Menu::findOrFail($id);
        $menu->update($request->all());

        return redirect()->route('menu.index')->with('success', 'Data menu makanan berhasil diperbarui!');
    }

    // 4. Hapus Data Menu
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return redirect()->route('menu.index')->with('success', 'Menu makanan berhasil dihapus dari sistem!');
    }
}