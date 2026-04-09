<?php

namespace App\Imports;

use App\Models\DongChi;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\Log;

class DongChiImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        // DEBUG: Ghi log toàn bộ hàng đang đọc để kiểm tra tên cột (Sau khi xong thì xóa dòng này)
        Log::info('Dữ liệu hàng Excel đang đọc:', $row);

        $formatDate = function ($value) {
            if (empty($value)) return null;
            try {
                if (is_numeric($value)) return Date::excelToDateTimeObject($value);
                return Carbon::createFromFormat('d/m/Y', $value);
            } catch (\Exception $e) {
                Log::warning("Không thể format ngày: " . $value);
                return null;
            }
        };

        // Kiểm tra điều kiện bắt buộc tối thiểu
        if (empty($row['ho_va_ten'])) {
            Log::error("Bỏ qua hàng do thiếu Họ tên.");
            return null;
        }

        return new DongChi([
            'ho_ten'             => mb_strtoupper($row['ho_va_ten'], 'UTF-8'),
            'ngay_sinh'          => $formatDate($row['ngay_sinh']),
            'dan_toc'            => $row['dan_toc'] ?? 'Kinh',
            'ton_giao'           => $row['ton_giao'] ?? 'Không',
            'cap_bac'            => $row['cap_bac'],
            'chuc_vu'            => $row['chuc_vu'],
            'don_vi'             => $row['don_vi'],
            'hoc_van'            => $row['hoc_van'],
            'loai_chinh_tri'     => $row['chinh_tri'],
            // Sửa lại key này (thường Laravel Excel bỏ dấu / và nối chữ)
            'ngay_vao_dang_doan' => $formatDate($row['ngay_vao_dangdoan'] ?? $row['ngay_vao_dang_doan'] ?? null),
            'que_quan'           => $row['que_quan'],
            'noi_dk_hktt'        => $row['noi_dkhktt'],
            'ho_ten_bo'          => $row['ho_ten_bo'],
            'nam_sinh_bo'        => $row['nam_sinh_bo'],
            'ho_ten_me'          => $row['ho_ten_me'],
            'nam_sinh_me'        => $row['nam_sinh_me'],
            'sdt_gia_dinh'       => $row['sdt_gia_dinh'],
            'ghi_chu'            => $row['ghi_chu'],
        ]);
    }
}
