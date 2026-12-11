<?php

namespace Modules\TripBooking\src\Models;

use App\Models\Ward;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Authetication\src\Models\User;
use Modules\TripBooking\src\Traits\Filterable;

class Trip extends Model
{
    use HasFactory, Filterable;

    protected $fillable = [
        'ma_sinh_vien',
        'hoan_canh_gia_dinh',
        'giay_xac_nhan',
        'hoan_canh_ban_than',
        'thong_tin_nguoi_lien_he',
        'so_dien_thoai_nguoi_than',
        'hanh_ly_mang_theo',
        'van_de_suc_khoe',
        'tinh_thanh',
        'ward_id',
        'dia_diem_xuong_xe',
        'dong_y_cam_ket',
        'trang_thai_ho_tro_khac',
        'noi_dung_ho_tro_khac',
    ];

    public function rUser(): BelongsTo
    {
        return $this->belongsTo( User::class, 'ma_sinh_vien', 'ma_sinh_vien' );            
    }
    
    public function rStudent(): BelongsTo
    {
        return $this->belongsTo( Student::class, 'ma_sinh_vien', 'ma_sinh_vien' );            
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }
}
