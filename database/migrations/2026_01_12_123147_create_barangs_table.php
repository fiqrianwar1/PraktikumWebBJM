<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // PENTING: Nama tabelnya 'barang' (tanpa s) biar cocok sama model kamu
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // Kode barang biasanya unik
            $table->string('nama');
            $table->integer('stok')->default(0); // Default stok 0
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('barang');
    }
};