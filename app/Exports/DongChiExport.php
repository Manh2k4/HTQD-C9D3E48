<?php

namespace App\Exports;

use App\Models\DongChi;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DongChiExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $query;

    // Nhận lại câu query đã lọc từ Controller
    public function __construct($query)
    {
        $this->query = $query;
    }

    public function query()
    {
        return $this->query;
    }

    // Định nghĩa tiêu đề cột cho Excel
    public function headings(): array
    {
        return [
            'STT',
            'Họ và Tên',
            'Ngày sinh',
            'Dân tộc',
            'Tôn giáo',
            'Cấp bậc',
            'Chức vụ',
            'Đơn vị',
            'Học vấn',
            'Chính trị',
            'Ngày vào Đảng/Đoàn',
            'Quê quán',
            'Nơi ĐKHKTT',
            'Họ tên Bố',
            'Năm sinh Bố',
            'Họ tên Mẹ',
            'Năm sinh Mẹ',
            'SĐT gia đình',
            'Ghi chú'
        ];
    }

    // Đổ dữ liệu vào từng cột tương ứng
    private static $stt = 1;
    public function map($dongchi): array
    {
        return [
            self::$stt++,
            $dongchi->ho_ten,
            $dongchi->ngay_sinh ? $dongchi->ngay_sinh->format('d/m/Y') : '',
            $dongchi->dan_toc,
            $dongchi->ton_giao,
            $dongchi->cap_bac,
            $dongchi->chuc_vu,
            $dongchi->don_vi,
            $dongchi->hoc_van,
            $dongchi->loai_chinh_tri,
            $dongchi->ngay_vao_dang_doan ? $dongchi->ngay_vao_dang_doan->format('d/m/Y') : '',
            $dongchi->que_quan,
            $dongchi->noi_dk_hktt,
            $dongchi->ho_ten_bo,
            $dongchi->nam_sinh_bo,
            $dongchi->ho_ten_me,
            $dongchi->nam_sinh_me,
            $dongchi->sdt_gia_dinh,
            $dongchi->ghi_chu,
        ];
    }

    // Style cho Excel (In đậm tiêu đề)
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
