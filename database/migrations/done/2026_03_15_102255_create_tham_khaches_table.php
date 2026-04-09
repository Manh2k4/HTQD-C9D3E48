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
        Schema::create('tham_khaches', function (Blueprint $table) {
            $table->id();

            // 1. Thông tin người ĐƯỢC thăm (Nhập tay để bảo mật)
            $table->string('ten_dong_chi');           // Họ tên người được thăm
            $table->integer('nam_sinh_dong_chi');     // Năm sinh người được thăm
            $table->string('don_vi_dong_chi')->nullable(); // Có thể thêm đơn vị để dễ lọc

            // 2. Thời gian thăm (Tách riêng để người già dễ nhập/nhìn)
            $table->date('ngay_den_tham');            // Ngày đi thăm (VD: 2024-10-20)
            $table->time('gio_den_tham');            // Giờ đi thăm (VD: 14:30)

            // 3. Thông tin người ĐI thăm (Đại diện)
            $table->string('ho_ten_khach');           // Họ tên người đại diện đi thăm
            $table->string('quan_he_khach');          // Mối quan hệ (Bố, mẹ, bạn...)
            $table->integer('so_luong_nguoi')->default(1); // Số lượng người đi cùng
            $table->string('sdt_khach')->nullable();  // Số điện thoại liên hệ
            $table->string('cccd_khach')->nullable(); // Số căn cước công dân

            // 4. Thông tin bổ sung
            $table->text('ghi_chu')->nullable();      // Quà cáp hoặc lời nhắn

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tham_khaches');
    }
};
