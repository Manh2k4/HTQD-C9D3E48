@extends('layouts.app')

@section('title', 'Chỉnh sửa Quân nhân - Đại đội 9')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-xl-10">
                <div class="card border-0 shadow-sm border-top border-warning border-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="m-0 fw-bold text-army-green text-uppercase">
                            <i class="bi bi-pencil-square me-2"></i>Chỉnh sửa thông tin: {{ $dongchi->ho_ten }}
                        </h5>
                        <a href="{{ route('dongchi.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Quay lại
                        </a>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('dongchi.update', $dongchi->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT') {{-- Bắt buộc phải có để Laravel hiểu là Update --}}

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
                                            value="{{ old('ho_ten', $dongchi->ho_ten) }}">
                                        @error('ho_ten')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Ngày sinh <span
                                                class="text-danger">*</span></label>
                                        {{-- Định dạng date cho input cần Y-m-d --}}
                                        <input type="date" name="ngay_sinh"
                                            class="form-control @error('ngay_sinh') is-invalid @enderror"
                                            value="{{ old('ngay_sinh', $dongchi->ngay_sinh ? $dongchi->ngay_sinh->format('Y-m-d') : '') }}">
                                        @error('ngay_sinh')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label fw-bold small">Ảnh chân dung quân nhân</label>
                                        <div class="d-flex align-items-start gap-3 p-2 border rounded bg-light">
                                            <!-- Hiển thị ảnh hiện tại -->
                                            <div class="text-center">
                                                <img id="preview_img" src="{{ $dongchi->anh_dai_dien_url }}"
                                                    class="img-thumbnail shadow-sm"
                                                    style="width: 80px; height: 100px; object-fit: cover; border: 2px solid #1b4332;">
                                                <div class="small text-muted mt-1" style="font-size: 0.7rem;">Ảnh hiện tại
                                                </div>
                                            </div>

                                            <!-- Ô chọn file mới -->
                                            <div class="flex-grow-1">
                                                <input type="file" name="anh_dai_dien" id="input_img"
                                                    class="form-control form-control-sm @error('anh_dai_dien') is-invalid @enderror"
                                                    onchange="previewImage(this)">
                                                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                                    <i class="bi bi-info-circle"></i> Định dạng: JPG, PNG. Tối đa 10MB.
                                                    <br>Để trống nếu muốn giữ nguyên ảnh cũ.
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
                                            value="{{ old('dan_toc', $dongchi->dan_toc) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Tôn giáo</label>
                                        <input type="text" name="ton_giao" class="form-control"
                                            value="{{ old('ton_giao', $dongchi->ton_giao) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Học vấn</label>
                                        <input type="text" name="hoc_van" class="form-control"
                                            value="{{ old('hoc_van', $dongchi->hoc_van) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Số điện thoại</label>
                                        <input type="text" name="sdt_gia_dinh" class="form-control"
                                            value="{{ old('sdt_gia_dinh', $dongchi->sdt_gia_dinh) }}">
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
                                            value="{{ old('cap_bac', $dongchi->cap_bac) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Chức vụ</label>
                                        <input type="text" name="chuc_vu" class="form-control"
                                            value="{{ old('chuc_vu', $dongchi->chuc_vu) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Đơn vị</label>
                                        <input type="text" name="don_vi" class="form-control"
                                            value="{{ old('don_vi', $dongchi->don_vi) }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold small">Loại chính trị</label>
                                        <select name="loai_chinh_tri" class="form-select">
                                            <option value="Đoàn"
                                                {{ old('loai_chinh_tri', $dongchi->loai_chinh_tri) == 'Đoàn' ? 'selected' : '' }}>
                                                Đoàn viên</option>
                                            <option value="Đảng"
                                                {{ old('loai_chinh_tri', $dongchi->loai_chinh_tri) == 'Đảng' ? 'selected' : '' }}>
                                                Đảng viên</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Quê quán</label>
                                        <input type="text" name="que_quan" class="form-control"
                                            value="{{ old('que_quan', $dongchi->que_quan) }}">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label fw-bold small">Nơi ĐKHKTT</label>
                                        <input type="text" name="noi_dk_hktt" class="form-control"
                                            value="{{ old('noi_dk_hktt', $dongchi->noi_dk_hktt) }}">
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
                                            value="{{ old('ho_ten_bo', $dongchi->ho_ten_bo) }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold small">Năm sinh bố</label>
                                        <input type="number" name="nam_sinh_bo" class="form-control"
                                            value="{{ old('nam_sinh_bo', $dongchi->nam_sinh_bo) }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold small">Họ tên Mẹ</label>
                                        <input type="text" name="ho_ten_me" class="form-control"
                                            value="{{ old('ho_ten_me', $dongchi->ho_ten_me) }}">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label fw-bold small">Năm sinh mẹ</label>
                                        <input type="number" name="nam_sinh_me" class="form-control"
                                            value="{{ old('nam_sinh_me', $dongchi->nam_sinh_me) }}">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">Ghi chú đặc điểm</label>
                                        <textarea name="ghi_chu" class="form-control" rows="2">{{ old('ghi_chu', $dongchi->ghi_chu) }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-end border-top pt-3">
                                <a href="{{ route('dongchi.index') }}" class="btn btn-light px-4">Hủy bỏ</a>
                                <button type="submit" class="btn btn-warning px-5 fw-bold">
                                    <i class="bi bi-check-circle me-1"></i> CẬP NHẬT HỒ SƠ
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
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    // Hiệu ứng đổi ảnh mượt mà
                    $('#preview_img').fadeOut(100, function() {
                        $(this).attr('src', e.target.result).fadeIn(100);
                    });
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush
