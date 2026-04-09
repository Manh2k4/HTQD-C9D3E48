@extends('layouts.app')

@section('title', 'Quản lý Thăm khách - Đại đội 9')

@section('content')
    <div class="container-fluid px-2 px-md-3">
        <!-- Header Page: Tự động xuống dòng trên mobile -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 mb-md-4 gap-3">
            <div>
                <h4 class="text-uppercase fw-bold text-dark mb-1 page-title">
                    <i class="bi bi-people-fill me-2 text-success"></i>Thăm khách / Thân nhân
                </h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Hệ thống</a></li>
                        <li class="breadcrumb-item active">Thăm khách</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('thamkhach.create') }}"
                    class="btn btn-primary btn-sm btn-md-normal shadow-sm px-3 flex-fill">
                    <i class="bi bi-plus-lg me-1"></i> <span class="d-none d-sm-inline">Đăng ký mới</span><span
                        class="d-inline d-sm-none">Đăng ký</span>
                </a>
                <button class="btn btn-success btn-sm btn-md-normal shadow-sm px-3 flex-fill">
                    <i class=" me-1"></i> <span class="d-none d-sm-inline">Xuất báo cáo word</span><span
                        class="d-inline d-sm-none">Xuất</span>
                </button>
            </div>
        </div>

        <!-- Stats Section: 2 cột trên mobile, 3 cột trên desktop -->
        <div class="row mb-3 g-2 g-md-3">
            <div class="col-6 col-md-4">
                <div class="card border-0 shadow-sm p-2 p-md-3 border-start border-primary border-4 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Tổng lượt</h6>
                            <h3 class="fw-bold mb-0 text-primary">{{ $ds_tham_khach->total() }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-2 rounded-circle d-none d-sm-block">
                            <i class="bi bi-calendar-check text-primary fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card border-0 shadow-sm p-2 p-md-3 border-start border-warning border-4 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Hôm nay</h6>
                            <h3 class="fw-bold mb-0 text-warning">
                                {{ $ds_tham_khach->where('ngay_den_tham', date('Y-m-d'))->count() }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-2 rounded-circle d-none d-sm-block">
                            <i class="bi bi-person-badge text-warning fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Table Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <form action="{{ route('thamkhach.index') }}" method="GET" class="row g-2">
                    <!-- Tìm kiếm keyword: Full width trên mobile -->
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-bold text-muted">Tìm kiếm</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                            <input type="text" name="keyword" class="form-control bg-light border-start-0"
                                value="{{ request('keyword') }}" placeholder="Tên khách, tên đồng chí...">
                        </div>
                    </div>

                    <!-- Lọc mốc TG & Ngày: Chia đôi hàng trên mobile -->
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-bold text-muted">Mốc thời gian</label>
                        <select name="period" class="form-select form-select-sm bg-light">
                            <option value="">-- Tất cả --</option>
                            <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Hôm nay</option>
                            <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>Tuần này</option>
                        </select>
                    </div>

                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-bold text-muted">Ngày cụ thể</label>
                        <input type="date" name="date" class="form-control form-control-sm bg-light"
                            value="{{ request('date') }}">
                    </div>

                    <div class="col-12 col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-dark btn-sm w-100 fw-bold">
                            <i class="bi bi-funnel me-1"></i> LỌC
                        </button>
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase fw-bold">
                            <tr class="text-nowrap">
                                <th class="ps-3 py-3" style="width: 50px;">STT</th>
                                <th class="py-3">Khách đến</th>
                                <th class="py-3">Quân nhân</th>
                                <th class="py-3 text-center">Thời gian</th>
                                <th class="py-3 d-none d-lg-table-cell">CCCD & Số lượng</th>
                                <th class="py-3 text-center">Trạng thái</th>
                                <th class="py-3 text-center pe-3">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ds_tham_khach as $item)
                                <tr>
                                    <td class="ps-3 fw-bold text-muted small">
                                        {{ ($ds_tham_khach->currentPage() - 1) * $ds_tham_khach->perPage() + $loop->iteration }}
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $item->ho_ten_khach }}</div>
                                        <div class="small text-primary"><i
                                                class="bi bi-telephone-fill me-1"></i>{{ $item->sdt_khach }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-success small">{{ $item->ten_dong_chi }}</div>
                                        <div class="small text-muted fst-italic" style="font-size: 0.7rem;">
                                            {{ $item->don_vi_dong_chi ?? 'Đại đội 9' }}</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="small fw-bold">{{ $item->ngay_den_tham->format('d/m/Y') }}</div>
                                        <span class="badge bg-info-subtle text-info border border-info-subtle"
                                            style="font-size: 0.65rem;">
                                            {{ \Carbon\Carbon::parse($item->gio_den_tham)->format('H:i') }}
                                        </span>
                                    </td>
                                    <td class="d-none d-lg-table-cell">
                                        <div class="small">Số lượng: <strong>{{ $item->so_luong_nguoi }}</strong></div>
                                        <div class="small text-muted">{{ $item->cccd_khach ?? 'N/A' }}</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-flex justify-content-center mb-1">
                                            <input class="form-check-input status-toggle" type="checkbox" role="switch"
                                                data-id="{{ $item->id }}"
                                                {{ $item->status == 'da_duyet' ? 'checked' : '' }}
                                                style="width: 32px; height: 16px;">
                                        </div>
                                        <span id="status-badge-{{ $item->id }}"
                                            class="badge {{ $item->status == 'da_duyet' ? 'bg-success' : 'bg-warning text-dark' }}"
                                            style="font-size: 0.65rem;">
                                            {{ $item->status == 'da_duyet' ? 'Đã duyệt' : 'Chờ' }}
                                        </span>
                                    </td>
                                    <td class="text-center pe-3">
                                        <div class="btn-group shadow-sm border rounded bg-white">
                                            <button class="btn btn-sm px-2 text-primary btn-view-detail"
                                                data-bs-toggle="modal" data-bs-target="#modalDetail"
                                                data-khach="{{ $item->ho_ten_khach }}"
                                                data-quanhe="{{ $item->quan_he_khach }}"
                                                data-sdt="{{ $item->sdt_khach }}"
                                                data-dongchi="{{ $item->ten_dong_chi }}"
                                                data-thoigian="{{ $item->ngay_den_tham->format('d/m/Y') }} {{ \Carbon\Carbon::parse($item->gio_den_tham)->format('H:i') }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <a href="#" class="btn btn-sm px-2 text-warning"><i
                                                    class="bi bi-pencil-square"></i></a>
                                            <button class="btn btn-sm px-2 text-danger"
                                                onclick="confirmDelete('{{ $item->id }}')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">Chưa có dữ liệu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white border-top py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                    <p class="small text-muted mb-0 text-center">Hiển thị
                        {{ $ds_tham_khach->firstItem() }}-{{ $ds_tham_khach->lastItem() }} /
                        {{ $ds_tham_khach->total() }} lượt</p>
                    <div class="pagination-sm">
                        {{ $ds_tham_khach->appends(request()->all())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Xem chi tiết (Tối ưu padding cho mobile) -->
    <div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
            <div class="modal-content border-0">
                <div class="modal-header bg-success text-white">
                    <h6 class="modal-title fw-bold text-uppercase"><i class="bi bi-person-lines-fill me-2"></i>Chi tiết
                        lượt thăm</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <div class="info-block mb-3">
                        <h6 class="text-success fw-bold border-bottom pb-2 small">NGƯỜI ĐẾN THĂM</h6>
                        <div class="d-flex justify-content-between small mb-1"><span>Họ tên:</span><span class="fw-bold"
                                id="detail-khach"></span></div>
                        <div class="d-flex justify-content-between small mb-1"><span>Điện thoại:</span><span
                                class="fw-bold text-primary" id="detail-sdt"></span></div>
                    </div>
                    <div class="info-block mb-3">
                        <h6 class="text-danger fw-bold border-bottom pb-2 small">QUÂN NHÂN ĐƯỢC THĂM</h6>
                        <div class="d-flex justify-content-between small mb-1"><span>Họ tên:</span><span
                                class="fw-bold text-danger" id="detail-dongchi"></span></div>
                    </div>
                    <div class="bg-light p-2 rounded small">
                        <strong>Thời gian:</strong> <span id="detail-thoigian"></span>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>


<!-- Các script xóa dữ liệu dùng SweetAlert nếu cần -->
@push('scripts')
    <script>
        $(document).ready(function() {
            // 1. Cấu hình CSRF Token một lần duy nhất cho mọi yêu cầu AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // 2. Xử lý nút gạt (Dùng .off().on() để chống nổ 2 thông báo)
            $(document).off('change', '.status-toggle').on('change', '.status-toggle', function(e) {
                e.preventDefault();

                const $this = $(this);
                const id = $this.data('id');
                const isChecked = $this.is(':checked');
                const badge = $(`#status-badge-${id}`);

                // Khóa nút để chống click liên tục
                $this.prop('disabled', true);

                $.ajax({
                    url: `/admin/tham-khach/${id}/status`,
                    type: "PATCH",
                    // Gửi thêm token ở đây cho chắc chắn nếu lỗi 419 vẫn còn
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            // Chỉ chạy vào đây khi DB đã lưu thành công
                            if (response.new_status === 'da_duyet') {
                                badge.removeClass('bg-warning text-dark').addClass('bg-success')
                                    .text('Đã duyệt');
                                toastr.success('Đã duyệt yêu cầu thành công');
                            } else {
                                badge.removeClass('bg-success').addClass('bg-warning text-dark')
                                    .text('Chờ duyệt');
                                toastr.info('Đã chuyển về trạng thái chờ duyệt');
                            }
                        } else {
                            // Nếu success = false (lỗi logic server)
                            $this.prop('checked', !isChecked);
                            toastr.error('Cập nhật thất bại!');
                        }
                    },
                    error: function(xhr) {
                        // Trả lại trạng thái nút gạt nếu lỗi (419, 500, 404...)
                        $this.prop('checked', !isChecked);

                        let errorMsg = 'Không thể kết nối máy chủ.';
                        if (xhr.status === 419) errorMsg =
                            'Phiên làm việc hết hạn, hãy F5 trang.';

                        Swal.fire('Thất bại', errorMsg, 'error');
                    },
                    complete: function() {
                        // Mở khóa nút sau khi xong
                        $this.prop('disabled', false);
                    }
                });
            });
            // --- 3. Xử lý Modal Chi tiết ---
            $('#modalDetail').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                const fields = [
                    'khach', 'quanhe', 'sdt', 'cccd', 'soluong',
                    'dongchi', 'namsinh', 'donvi', 'thoigian', 'ghichu'
                ];

                fields.forEach(field => {
                    const value = button.data(field) || '...';
                    $(`#detail-${field}`).text(value);
                });
            });

            // --- 4. Xử lý Xóa (SweetAlert2) ---
            window.confirmDelete = function(id) {
                if (typeof Swal === 'undefined') {
                    if (confirm('Bạn có chắc chắn muốn xóa?')) {
                        // Thực hiện submit form xóa tại đây
                    }
                    return;
                }

                Swal.fire({
                    title: 'Xác nhận xóa?',
                    text: "Dữ liệu này sẽ không thể khôi phục!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Xóa ngay',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Tạo một form ẩn để submit delete (đúng chuẩn Laravel)
                        let form = $(`<form action="{{ url('admin/tham-khach') }}/${id}" method="POST">
                        @csrf
                        @method('DELETE')
                    </form>`);
                        $('body').append(form);
                        form.submit();
                    }
                });
            };
        });
    </script>
@endpush
@endsection
@push('styles')
@push('styles')
    <style>
        /* Nút gạt trạng thái */
        .form-check-input:checked {
            background-color: #198754 !important;
            border-color: #198754 !important;
        }

        .form-check-input {
            background-color: #ffc107;
            border-color: #ffb700;
            transition: all .2s ease-in-out;
        }

        @media (max-width: 768px) {
            .breadcrumb {
                display: none;
            }

            /* Ẩn breadcrumb trên mobile để rảnh chỗ */
            .page-title {
                font-size: 1.1rem !important;
            }

            .stats-card h3 {
                font-size: 1.4rem !important;
            }

            .table-responsive {
                font-size: 0.85rem;
            }

            .btn-group-mobile {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            /* Thu nhỏ padding để tiết kiệm không gian */
            .card-body,
            .modal-body {
                padding: 15px !important;
            }
        }
    </style>
@endpush
@endpush
