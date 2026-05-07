<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('anggarans', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke tabel menus
        $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
        $table->integer('harga_per_porsi');
        $table->integer('jumlah_siswa');
        $table->integer('total_biaya');
        $table->timestamps();
    });
}
};
