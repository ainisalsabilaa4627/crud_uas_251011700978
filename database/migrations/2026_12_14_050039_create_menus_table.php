<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('gambar');
            $table->string('nama_menu');
            $table->string('kategori');
            $table->unsignedBigInteger('harga');
            $table->text('deskripsi');
            $table->enum('level_pedas', [
                'Tidak Pedas',
                'Level 1',
                'Level 2',
                'Level 3',
                'Level 4',
                'Level 5'
            ]);
            $table->enum('status', ['Tersedia', 'Habis'])
                  ->default('Tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
