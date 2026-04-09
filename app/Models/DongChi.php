<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class DongChi extends Model
{
    use HasFactory, SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table = 'dong_chis';

    /**
     * Chống Mass Assignment.
     * Liệt kê các trường được phép thêm/sửa vào database.
     */
    protected $fillable = [
        'ho_ten',
        'ngay_sinh',
        'anh_dai_dien',
        'dan_toc',
        'ton_giao',
        'cap_bac',
        'chuc_vu',
        'don_vi',
        'hoc_van',
        'loai_chinh_tri',
        'ngay_vao_dang_doan',
        'que_quan',
        'noi_dk_hktt',
        'ho_ten_bo',
        'nam_sinh_bo',
        'ho_ten_me',
        'nam_sinh_me',
        'sdt_gia_dinh',
        'ghi_chu',
    ];

    /**
     * Ép kiểu dữ liệu khi lấy ra từ database (Casting).
     */
    protected $casts = [
        'ngay_sinh' => 'date:d/m/Y',
        'ngay_vao_dang_doan' => 'date:d/m/Y',
        'created_at' => 'datetime:H:i d/m/Y',
    ];

    // =========================================================================
    // ACCESSORS & MUTATORS (Xử lý dữ liệu hiển thị)
    // =========================================================================

    /**
     * Trả về URL đầy đủ của ảnh đại diện.
     * Nếu không có ảnh, trả về một ảnh mặc định.
     */
    protected function anhDaiDienUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->anh_dai_dien && Storage::disk('public')->exists($this->anh_dai_dien)) {
                // Chuyển sang đường dẫn tuyệt đối (http://127.0.0.1:8000/...)
                return asset(Storage::url($this->anh_dai_dien));
            }
            // Ảnh mặc định cũng phải dùng đường dẫn tuyệt đối
            return asset('images/default-avatar.png');
        });
    }


    /**
     * Tính tuổi dựa trên ngày sinh.
     */
    protected function tuoi(): Attribute
    {
        return Attribute::get(fn() => Carbon::parse($this->ngay_sinh)->age);
    }

    /**
     * Viết hoa họ tên trước khi lưu vào database.
     */
    protected function hoTen(): Attribute
    {
        return Attribute::set(fn($value) => mb_strtoupper($value, 'UTF-8'));
    }

    // =========================================================================
    // QUERY SCOPES (Bộ lọc tìm kiếm linh hoạt)
    // =========================================================================

    /**
     * Scope tìm kiếm nhanh theo tên hoặc quê quán.
     * Sử dụng: DongChi::search('Lâm Anh')->get();
     */
    public function scopeSearch($query, $keyword)
    {
        if ($keyword) {
            return $query->where('ho_ten', 'LIKE', "%{$keyword}%")
                ->orWhere('que_quan', 'LIKE', "%{$keyword}%");
        }
        return $query;
    }

    /**
     * Scope lọc theo đơn vị.
     * Sử dụng: DongChi::byDonVi('c9d3')->get();
     */
    public function scopeByDonVi($query, $donVi)
    {
        if ($donVi) {
            return $query->where('don_vi', $donVi);
        }
        return $query;
    }

    /**
     * Scope lọc theo loại chính trị (Đảng/Đoàn).
     */
    public function scopeByChinhTri($query, $loai)
    {
        if ($loai) {
            return $query->where('loai_chinh_tri', $loai);
        }
        return $query;
    }
}
