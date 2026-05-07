<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggaran extends Model
{
    use HasFactory;

    protected $fillable = ['menu_id', 'harga_per_porsi', 'jumlah_siswa', 'total_biaya'];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}