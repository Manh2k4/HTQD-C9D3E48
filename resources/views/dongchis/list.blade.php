@extends('layouts.app')

@section('title', 'Quản lý Quân nhân - Đại đội 9')

@section('content')
    <div class="container-fluid px-2 px-md-3">
        <!-- Khối Thống kê: col-6 trên mobile (2 card/hàng), col-md-3 trên desktop (4 card/hàng) -->
        <div class="row mb-3 mb-md-4 g-2 g-md-3">
            @foreach ([['title' => 'Tổng quân số', 'value' => $stats['total'], 'color' => 'primary', 'icon' => 'people-fill'], ['title' => 'Đảng viên', 'value' => $stats['dang_vien'], 'color' => 'danger', 'icon' => 'shield-check'], ['title' => 'Đơn vị', 'value' => $stats['ten_don_vi'], 'color' => 'success', 'icon' => 'building-fill'], ['title' => 'Đoàn viên', 'value' => $stats['doan_vien'], 'color' => 'warning', 'icon' => 'flag-fill']] as $stat)
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm border-start border-{{ $stat['color'] }} border-4 h-100">
                        <div class="card-body d-flex justify-content-between align-items-center stats-card">
                            <div>
                                <h6 class="text-muted small text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">
                                    {{ $stat['title'] }}</h6>
                                <h3 class="fw-bold mb-0 text-{{ $stat['color'] }}">{{ $stat['value'] }}</h3>
                            </div>
                            <div class="bg-{{ $stat['color'] }} bg-opacity-10 p-2 p-md-3 rounded d-none d-sm-block">
                                <i class="bi bi-{{ $stat['icon'] }} fs-4 text-{{ $stat['color'] }}"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Container chính -->
        <div class="bg-white rounded shadow-sm p-3">
            <!-- Header & Nút chức năng -->
            <div
                class="d-flex justify-content-between align-items-md-center flex-column flex-md-row mb-3 pb-2 border-bottom gap-3">
                <h5 class="fw-bold m-0 text-army-green text-uppercase">
                    <i class="bi bi-filter-square-fill me-2"></i>QUẢN LÝ QUÂN SỐ
                </h5>
                <div class="d-flex flex-wrap gap-2">
                    <!-- Nút Thùng Rác -->
                    <a href="{{ route('dongchi.trash') }}" class="btn btn-outline-danger btn-sm position-relative">
                        <i class="bi bi-trash3"></i> <span class="d-none d-sm-inline">Thùng rác</span>
                        @if ($trashCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $trashCount }}
                            </span>
                        @endif
                    </a>

                    <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalImport">
                        <i class="bi bi-file-earmark-arrow-up"></i> <span class="d-none d-sm-inline">Nhập</span>
                    </button>

                    <a href="{{ route('dongchi.export', request()->all()) }}" class="btn btn-success btn-sm">
                        <i class="bi bi-file-earmark-spreadsheet"></i> <span class="d-none d-sm-inline">Xuất</span>
                    </a>

                    <a class="btn btn-primary btn-sm" href="{{ route('dongchi.create') }}">
                        <i class="bi bi-person-plus"></i> Thêm mới
                    </a>
                </div>
            </div>

            <!-- Form Lọc: Chia cột thông minh trên mobile -->
            <form action="{{ route('dongchi.index') }}" method="GET" class="row g-2 mb-4">
                <div class="col-12 col-md-3">
                    <label class="small fw-bold">Từ khóa</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Tên, quê quán..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-6 col-md-2">
                    <label class="small fw-bold">Trung đội</label>
                    <select name="trung_doi" class="form-select form-select-sm">
                        <option value="">-- Tất cả --</option>
                        @foreach (['b1' => 'B1', 'b2' => 'B2', 'b3' => 'B3'] as $key => $val)
                            <option value="{{ $key }}" {{ request('trung_doi') == $key ? 'selected' : '' }}>
                                {{ $val }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="small fw-bold">Tiểu đội</label>
                    <select name="tieu_doi" class="form-select form-select-sm">
                        <option value="">-- Tất cả --</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="a{{ $i }}" {{ request('tieu_doi') == 'a' . $i ? 'selected' : '' }}>
                                A{{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="small fw-bold">Chức vụ</label>
                    <select name="chuc_vu" class="form-select form-select-sm">
                        <option value="">-- Tất cả --</option>
                        @foreach (['ct' => 'Đại đội trưởng', 'ctv' => 'Chính trị viên', 'bt' => 'Trung đội trưởng', 'at' => 'Tiểu đội trưởng', 'cs' => 'Chiến sĩ'] as $key => $val)
                            <option value="{{ $key }}" {{ request('chuc_vu') == $key ? 'selected' : '' }}>
                                {{ $val }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <label class="small fw-bold">Chính trị</label>
                    <select name="chinh_tri" class="form-select form-select-sm">
                        <option value="">-- Tất cả --</option>
                        <option value="Đảng" {{ request('chinh_tri') == 'Đảng' ? 'selected' : '' }}>Đảng viên</option>
                        <option value="Đoàn" {{ request('chinh_tri') == 'Đoàn' ? 'selected' : '' }}>Đoàn viên</option>
                    </select>
                </div>

                <div class="col-12 col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-dark btn-sm w-100 fw-bold">LỌC</button>
                </div>
            </form>

            <!-- Bảng dữ liệu -->
            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="table-light text-nowrap">
                        <tr class="small text-uppercase fw-bold">
                            <th class="text-center py-3">STT</th>
                            <th class="py-3">Họ tên / Ngày sinh</th>
                            <th class="py-3 text-center">Cấp bậc / Chức vụ</th>
                            <th class="py-3 text-center d-none d-md-table-cell">Đơn vị</th>
                            <th class="py-3 text-center">Chính trị</th>
                            <th class="py-3 d-none d-lg-table-cell">Quê quán</th>
                            <th class="py-3 text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ds_dong_chi as $item)
                            <tr>
                                <td class="text-center fw-bold text-muted small">
                                    {{ ($ds_dong_chi->currentPage() - 1) * $ds_dong_chi->perPage() + $loop->iteration }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item->anh_dai_dien_url }}"
                                            class="border shadow-sm d-none d-sm-block me-2"
                                            style="width: 35px; height: 45px; border-radius: 4px; object-fit: cover;">
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $item->ho_ten }}
                                            </div>
                                            <small class="text-muted"
                                                style="font-size: 0.75rem;">{{ $item->ngay_sinh->format('d/m/Y') }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-dark px-2" style="font-size: 0.7rem;">{{ $item->cap_bac }}</span>
                                    <div class="small text-muted mt-1" style="font-size: 0.7rem;">{{ $item->chuc_vu }}
                                    </div>
                                </td>
                                <td class="text-center fw-bold text-success d-none d-md-table-cell small">
                                    {{ strtoupper($item->don_vi) }}</td>
                                <td class="text-center">
                                    <span
                                        class="badge {{ $item->loai_chinh_tri == 'Đảng' ? 'bg-danger' : 'bg-info text-dark' }}"
                                        style="font-size: 0.65rem;">
                                        {{ $item->loai_chinh_tri }}
                                    </span>
                                </td>
                                <td class="d-none d-lg-table-cell">
                                    <div class="small text-truncate" style="max-width: 150px;">{{ $item->que_quan }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <button class="btn btn-light btn-sm border btn-show-detail"
                                            data-id="{{ $item->id }}"><i
                                                class="bi bi-eye-fill text-primary"></i></button>
                                        <a href="{{ route('dongchi.edit', $item->id) }}"
                                            class="btn btn-light btn-sm border"><i
                                                class="bi bi-pencil-square text-warning"></i></a>
                                        <form action="{{ route('dongchi.destroy', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-light btn-sm border"
                                                onclick="return confirm('Xóa hồ sơ này?')"><i
                                                    class="bi bi-trash3-fill text-danger"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">Không có dữ liệu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex justify-content-center">
                {{ $ds_dong_chi->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            const modalDetail = $('#modalDetail');
            const modalContent = $('#modalContent');
            const btnPrint = $('#btnPrintProfile');

            // 1. XỬ LÝ XEM CHI TIẾT QUA AJAX (Giữ nguyên logic cũ nhưng thêm xóa disabled)
            $('.btn-show-detail').on('click', function() {
                let id = $(this).data('id');
                btnPrint.prop('disabled', true);
                modalContent.html(
                    '<div class="text-center py-5"><div class="spinner-border text-success"></div><p class="mt-2 text-muted">Đang tải hồ sơ...</p></div>'
                );
                modalDetail.modal('show');

                $.ajax({
                    url: `{{ url('dong-chis') }}/${id}`,
                    method: 'GET',
                    success: function(response) {
                        modalContent.html(response);
                        btnPrint.prop('disabled', false);
                    },
                    error: function() {
                        modalContent.html(
                            `<div class="alert alert-danger m-4 text-center">Lỗi: Không thể tải dữ liệu!</div>`
                        );
                    }
                });
            });

            // 2. XỬ LÝ IN ẤN - HỆ THỐNG LAYOUT CHUYÊN BIỆT CHO MÁY IN
            btnPrint.on('click', function() {
                // Lấy nội dung HTML
                const content = document.getElementById('modalContent').innerHTML;

                // Tạo cửa sổ in mới
                const printWin = window.open('', '_blank', 'height=900,width=1100');

                printWin.document.write(`
                <html>
                <head>
                    <title>HỒ SƠ QUÂN NHÂN - ĐẠI ĐỘI 9</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
                    <style>
                        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');
                        
                        /* CẤU HÌNH CHUNG */
                        body { font-family: 'Roboto', Arial, sans-serif; background: #fff !important; margin: 0; padding: 0; color: #000; }
                        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }

                        /* KHỔ GIẤY A4 CHUẨN */
                        @page { size: A4; margin: 1.5cm; }

                        /* HEADER TRANG TRỌNG */
                        .header-print { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #000; padding-bottom: 10px; }
                        .header-print h4 { text-transform: uppercase; font-weight: bold; margin-bottom: 5px; font-size: 16pt; }
                        .header-print h5 { font-weight: bold; font-size: 14pt; margin: 0; }

                        /* LAYOUT CHIA CỘT CỐ ĐỊNH (KHÔNG DÙNG BOOTSTRAP COL ĐỂ TRÁNH LỖI) */
                        .cv-container { display: flex; width: 100%; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; min-height: 800px; }
                        
                        /* Cột trái 30% - Nhận diện */
                        .cv-sidebar { width: 32%; background-color: #f8f9fa !important; border-right: 1px solid #dee2e6; padding: 30px 15px; text-align: center; flex-shrink: 0; }
                        .cv-sidebar img { width: 170px; height: 230px; object-fit: cover; border: 4px solid #1b4332 !important; border-radius: 6px; margin-bottom: 15px; }
                        .cv-sidebar h3 { font-weight: bold; text-transform: uppercase; font-size: 15pt; color: #000; margin-bottom: 10px; }
                        
                        /* Cột phải 70% - Nội dung */
                        .cv-main { width: 68%; padding: 25px; background: #fff; }

                        /* STYLE CÁC MỤC CHI TIẾT */
                        .section-title {
                            background-color: #f8f9fa !important;
                            color: #1b4332 !important;
                            padding: 8px 12px;
                            font-weight: bold;
                            text-transform: uppercase;
                            border-left: 5px solid #1b4332 !important;
                            font-size: 11pt;
                            margin-bottom: 15px;
                            width: 100%;
                            display: block;
                        }

                        /* CHỐNG TRÀN CHỮ - CỰC KỲ QUAN TRỌNG */
                        .info-item { margin-bottom: 12px; }
                        .info-label { color: #666; font-size: 10pt; display: block; }
                        .info-value { font-weight: bold; font-size: 11pt; display: block; word-wrap: break-word; overflow-wrap: break-word; white-space: normal; }
                        
                        /* Layout lưới 2 cột bên trong main */
                        .grid-row { display: flex; flex-wrap: wrap; margin-bottom: 20px; }
                        .grid-6 { width: 50%; padding-right: 10px; }
                        .grid-12 { width: 100%; }

                        /* Timeline & Badges */
                        .badge { padding: 6px 12px !important; border-radius: 4px !important; font-size: 10pt !important; }
                        .bg-army-green { background-color: #1b4332 !important; color: white !important; }
                        .dot-timeline { display: inline-block; width: 10px; height: 10px; background: #198754; border-radius: 50%; margin-right: 10px; }
                        
                        /* Ép xuống dòng cho Quê quán / Bố mẹ */
                        .force-full-width { width: 100% !important; margin-top: 10px; border-top: 1px dashed #ccc; pt-2; }

                    </style>
                </head>
                <body>
                    <div class="header-print">
                        <h4>QUÂN ĐỘI NHÂN DÂN VIỆT NAM</h4>
                        <h5>ĐẠI ĐỘI 9 - TIỂU ĐOÀN 3</h5>
                    </div>

                    <div class="cv-container">
                        ${content}
                    </div>

                    <script>
                        window.onload = function() {
                            // Sửa lại layout sau khi nạp HTML để khớp với CSS In
                            // Chuyển đổi các cột Bootstrap md-4/8 sang class CV cố định
                            const row = document.querySelector('.row');
                            if(row) {
                                const cols = row.children;
                                if(cols.length >= 2) {
                                    cols[0].className = 'cv-sidebar';
                                    cols[1].className = 'cv-main';
                                }
                            }

                            // Chờ 1 giây để ảnh và CSS Render xong hoàn toàn
                            setTimeout(() => {
                                window.print();
                                window.close();
                            }, 1000);
                        };
                    <\/script>
                </body>
                </html>
            `);

                printWin.document.close();
            });
        });
    </script>
@endpush
<style>
    @media (max-width: 768px) {

        /* Thu nhỏ tiêu đề để không chiếm chỗ */
        .text-army-green {
            font-size: 1rem !important;
        }

        /* Chỉnh card thống kê thành 2 cột trên mobile thay vì 1 cột quá dài */
        .stats-card {
            padding: 0.75rem !important;
        }

        .stats-card i {
            font-size: 1.5rem !important;
        }

        .stats-card h3 {
            font-size: 1.25rem !important;
        }

        /* Nút thao tác trong bảng to hơn để dễ bấm cảm ứng */
        .btn-group .btn {
            padding: 0.4rem 0.6rem;
        }

        /* Ép bảng không bị tràn khung */
        .table-responsive {
            border: 0;
            margin-bottom: 0;
        }

        /* Header của bộ lọc */
        .filter-header {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 10px;
        }
    }
</style>
