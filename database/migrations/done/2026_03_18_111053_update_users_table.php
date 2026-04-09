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
        Schema::table('users', function (Blueprint $table) {
            // Không thêm $table->id() ở đây vì bảng users đã có id rồi

            // Thêm các cột mới sau cột password
            $table->string('cap_bac')->nullable()->after('password');
            $table->string('chuc_vu')->nullable()->after('cap_bac');
            $table->text('ghi_chu')->nullable()->after('chuc_vu');

            // Thêm khóa ngoại role_id (Đảm bảo bảng roles đã được tạo trước đó)
            $table->foreignId('role_id')->nullable()->after('id')->constrained('roles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
