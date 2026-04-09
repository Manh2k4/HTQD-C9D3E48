<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ThamKhach extends Model
{
    use HasFactory;

    protected $table = 'tham_khaches';

    protected $fillable = [
        'ten_dong_chi',
        'nam_sinh_dong_chi',
        'don_vi_dong_chi',
        'ngay_den_tham',
        'gio_den_tham',
        'ho_ten_khach',
        'quan_he_khach',
        'so_luong_nguoi',
        'sdt_khach',
        'cccd_khach',
        'ghi_chu',
        'status',
    ];

    // Ép kiểu để khi lấy ra là đối tượng Carbon dễ định dạng
    protected $casts = [
        'ngay_den_tham' => 'date',
        // gio_den_tham lưu string hoặc custom cast tùy ý
    ];


    /**
     * Scope tìm kiếm khách thăm theo tên hoặc tên đồng chí
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where('ho_ten_khach', 'LIKE', "%$keyword%")
            ->orWhere('ten_dong_chi', 'LIKE', "%$keyword%");
    }
}
