<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->enum('level_manis', [
                'Tidak Manis',
                'Level 1',
                'Level 2',
                'Level 3',
                'Level 4',
                'Level 5'
            ])->default('Tidak Manis')->after('level_pedas');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn('level_manis');
        });
    }
};
