<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('menus', function (Blueprint $table) {
        $table->id(); // Ini akan jadi id_menu otomatis
        $table->string('nama_menu');
        $table->integer('kalori');
        $table->integer('protein');
        $table->integer('karbohidrat');
        $table->integer('lemak');
        $table->timestamps(); // Membuat kolom created_at & updated_at
    });
}
};
