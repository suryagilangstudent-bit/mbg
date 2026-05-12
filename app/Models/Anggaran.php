<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggaran extends Model
{
    use HasFactory;

    // Pastikan SEMUA kolom baru ini terdaftar di sini!
    protected $fillable = [
        'tanggal',
        'menu_id',
        'jumlah_siswa',
        'total_harga',
        'sumber_dana',
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
}