<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menus';

    protected $fillable = [
        'gambar',
        'nama_menu',
        'kategori',
        'harga',
        'deskripsi',
        'level_pedas',
        'level_manis',
        'status',
        'is_best_seller',
    ];

    protected $casts = [
        'is_best_seller' => 'boolean',
    ];
}
