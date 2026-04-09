<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dong_chis', function (Blueprint $table) {
           $table->id();
        
            // Thông tin cá nhân cơ bản
            $table->string('ho_ten');
            $table->date('ngay_sinh');
            $table->string('anh_dai_dien')->nullable(); // Lưu đường dẫn ảnh
        
            // Thông tin chung (Lưu trực tiếp dạng chữ)
            $table->string('dan_toc')->default('Kinh');
            $table->string('ton_giao')->default('Không');
            $table->string('cap_bac')->nullable(); // Ví dụ: 3/
            $table->string('chuc_vu')->nullable(); // Ví dụ: ct
            $table->string('don_vi')->nullable();  // Ví dụ: c9d3
            
            // Học vấn và Chính trị
            $table->string('hoc_van')->nullable(); // Ví dụ: 12/12
            $table->string('loai_chinh_tri')->nullable(); // Ví dụ: Đảng hoặc Đoàn
            $table->date('ngay_vao_dang_doan')->nullable();
            
            // Địa chỉ
            $table->string('que_quan')->nullable();
            $table->string('noi_dk_hktt')->nullable(); // Nơi đăng ký HKTT
            
            // Thông tin Gia đình (Gộp chung để CRUD cho nhanh)
            $table->string('ho_ten_bo')->nullable();
            $table->string('nam_sinh_bo')->nullable();
            $table->string('ho_ten_me')->nullable();
            $table->string('nam_sinh_me')->nullable();
            
            // Ghi chú và Liên hệ
            $table->string('sdt_gia_dinh')->nullable();
            $table->text('ghi_chu')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dong_chis');
    }
};
