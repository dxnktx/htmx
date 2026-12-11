<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->unsignedTinyInteger('trang_thai_ho_tro_khac')
                ->nullable()
                ->after('dong_y_cam_ket');
            $table->text('noi_dung_ho_tro_khac')
                ->nullable()
                ->after('trang_thai_ho_tro_khac');
        });
    }

    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn([
                'noi_dung_ho_tro_khac',
                'trang_thai_ho_tro_khac',
            ]);
        });
    }
};
