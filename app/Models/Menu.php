<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
    'nama_menu',
    'kalori',
    'protein',
    'karbohidrat',
    'lemak', // Tambahkan ini
    'harga',
    'deskripsi',
];

    // Relasi One-to-One ke tabel Anggaran
    public function anggaran()
    {
        return $this->hasOne(Anggaran::class);
    }
}