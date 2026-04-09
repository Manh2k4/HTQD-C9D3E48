@extends('layouts.app')

@section('title', 'Thêm Mới Quân nhân - Đại đội 9')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card border-0 shadow-sm border-top border-primary border-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="m-0 fw-bold text-army-green text-uppercase">
                            <i class="bi bi-person-plus-fill me-2"></i>Tiếp nhận quân nhân mới
                        </h5>
                        <a href="{{ route('dongchi.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Quay lại
                        </a>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('dongchi.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- PHẦN 1: THÔNG TIN CƠ BẢN -->
                            <div class="mb-4">
                                <h6 class="text-primary border-bottom pb-2 fw-bold text-uppercase">
                                    <i class="bi bi-info-circle-fill me-1"></i> 1. Thông tin quân nhân
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Họ và tên <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="ho_ten"
                                            class="form-control @error('ho_ten') is-invalid @enderror"
                                            value="{{ old('ho_ten') }}" placeholder="VD: NGUYỄN VĂN A">
                                        @error('ho_ten')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Ngày tháng năm sinh <span
                                                class="text-danger">*</span></label>
                                        <input type="date" name="ngay_sinh"
                                            class="form-control @error('ngay_sinh') is-invalid @enderror"
                                            value="{{ old('ngay_sinh') }}">
                                        @error('ngay_sinh')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label fw-bold small">Ảnh chân dung quân
                                            nhân</label>
                                        <div class="d-flex align-items-center gap-3 p-2 border rounded bg-light shadow-sm">

                                            <!-- Khung hiển thị ảnh (Mặc định ẩn hoàn toàn bằng d-none) -->
                                            <div id="preview_box" class="text-center d-none border-end pe-3">
                                                <img id="create_preview_img" src="" class="img-thumbnail shadow-sm"
                                                    style="width: 80px; height: 100px; object-fit: cover; border: 2px solid #1b4332;">
                                                <div class="small text-muted mt-1" style="font-size: 0.65rem;">HÌNH ẢNH
                                                </div>
                                            </div>

                                            <!-- Ô chọn file -->
                                            <div class="flex-grow-1">
                                                <input type="file" name="anh_dai_dien" id="create_input_img"
                                                    class="form-control form-control-sm @error('anh_dai_dien') is-invalid @enderror"
                                                    onchange="previewImageCreate(this)" accept="image/*">
                                                <!-- Senior tip: Thêm accept để lọc file ngay khi chọn -->

                                                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                                    <i class="bi bi-info-circle-fill text-primary"></i> <b>Yêu cầu: Định
                                                        dạng: JPG, PNG (Tối đa 10MB).</b>
                                                </small>
                                                @error('anh_dai_dien')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Dân tộc</label>
                                        <input type="text" name="dan_toc" class="form-control"
                                            value="{{ old('dan_toc', 'Kinh') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Tôn giáo</label>
                                        <input type="text" name="ton_giao" class="form-control"
                                            value="{{ old('ton_giao', 'Không') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Học vấn</label>
                                        <input type="text" name="hoc_van" class="form-control"
                                            value="{{ old('hoc_van', '12/12') }}" placeholder="VD: 12/12">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Số điện thoại liên hệ</label>
                                        <input type="text" name="sdt_gia_dinh" class="form-control"
                                            value="{{ old('sdt_gia_dinh') }}" placeholder="09xxxxxxxx">
                                    </div>
                                </div>
                            </div>

                            <!-- PHẦN 2: CHÍNH TRỊ - ĐƠN VỊ -->
                            <div class="mb-4">
                                <h6 class="text-primary border-bottom pb-2 fw-bold text-uppercase">
                                    <i class="bi bi-shield-check me-1"></i> 2. Cấp bậc - Chức vụ - Đơn vị
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Cấp bậc</label>
                                        <input type="text" name="cap_bac" class="form-control"
                                            value="{{ old('cap_bac') }}" placeholder="VD: B2 (Binh nhì)">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Chức vụ</label>
                                        <input type="text" name="chuc_vu" class="form-control"
                                            value="{{ old('chuc_vu') }}" placeholder="VD: cs (Chiến sĩ)">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Đơn vị (Tiểu đội/Trung đội)</label>
                                        <input type="text" name="don_vi" class="form-control"
                                            value="{{ old('don_vi') }}" placeholder="VD: a1b1">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Loại chính trị</label>
                                        <select name="loai_chinh_tri" class="form-select">
                                            <option value="Đoàn"
                                                {{ old('loai_chinh_tri') == 'Đoàn' ? 'selected' : '' }}>
                                                Đoàn viên</option>
                                            <option value="Đảng"
                                                {{ old('loai_chinh_tri') == 'Đảng' ? 'selected' : '' }}>
                                                Đảng viên</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Ngày vào Đảng/Đoàn</label>
                                        <input type="date" name="ngay_vao_dang_doan" class="form-control"
                                            value="{{ old('ngay_vao_dang_doan') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Quê quán</label>
                                        <input type="text" name="que_quan" class="form-control"
                                            value="{{ old('que_quan') }}" placeholder="Xã, Huyện, Tỉnh">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label fw-bold small">Nơi ĐKHKTT</label>
                                        <input type="text" name="noi_dk_hktt" class="form-control"
                                            value="{{ old('noi_dk_hktt') }}" placeholder="Địa chỉ thường trú">
                                    </div>
                                </div>
                            </div>

                            <!-- PHẦN 3: THÔNG TIN GIA ĐÌNH -->
                            <div class="mb-4">
                                <h6 class="text-primary border-bottom pb-2 fw-bold text-uppercase">
                                    <i class="bi bi-people-fill me-1"></i> 3. Quan hệ gia đình
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Họ tên Bố</label>
                                        <input type="text" name="ho_ten_bo" class="form-control"
                                            value="{{ old('ho_ten_bo') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold small">Năm sinh</label>
                                        <input type="number" name="nam_sinh_bo" class="form-control"
                                            value="{{ old('nam_sinh_bo') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Họ tên Mẹ</label>
                                        <input type="text" name="ho_ten_me" class="form-control"
                                            value="{{ old('ho_ten_me') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold small">Năm sinh</label>
                                        <input type="number" name="nam_sinh_me" class="form-control"
                                            value="{{ old('nam_sinh_me') }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">Ghi chú đặc điểm quân nhân</label>
                                        <textarea name="ghi_chu" class="form-control" rows="2">{{ old('ghi_chu') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end border-top pt-3">
                                <button type="reset" class="btn btn-light px-4">Hủy nhập</button>
                                <button type="submit" class="btn btn-primary px-5 fw-bold">
                                    <i class="bi bi-save me-1"></i> HOÀN TẤT THÊM MỚI
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function previewImageCreate(input) {
            const previewBox = $('#preview_box');
            const previewImg = $('#create_preview_img');

            // 1. Nếu có file được chọn
            if (input.files && input.files[0]) {
                const file = input.files[0];

                // Kiểm tra dung lượng (10MB)
                if (file.size > 10 * 1024 * 1024) {
                    alert("Lỗi tác vụ: File ảnh quá lớn (Tối đa 10MB)!");
                    resetPreview(input);
                    return false;
                }

                // Đọc file và hiển thị
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.attr('src', e.target.result);

                    // Hiển thị khung với hiệu ứng mượt
                    previewBox.hide().removeClass('d-none').fadeIn(300);
                }
                reader.readAsDataURL(file);

            } else {
                // 2. Nếu hủy chọn file hoặc không có file
                resetPreview(input);
            }
        }

        // Hàm phụ để reset trạng thái (Senior code: tránh lặp lại logic)
        function resetPreview(input) {
            $('#preview_box').fadeOut(200, function() {
                $(this).addClass('d-none');
                $('#create_preview_img').attr('src', '');
            });
            input.value = ""; // Xóa trắng input file
        }
    </script>
@endpush
