@include('thamkhachs.layouts.header')
@include('sweetalert::alert')
<div class="container mt-5">
    <div class="content-card">
        <!-- Hiển thị thông báo thành công to rõ ràng -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <h4 class="alert-heading text-center fw-bold">✓ {{ session('success') }}</h4>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <!-- Thêm đoạn này vào ngay trước thẻ <form> hoặc trong container -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-success fw-bold m-0"><i class="bi bi-file-earmark-text"></i> PHIẾU ĐĂNG KÝ</h5>
            <a href="{{ route('thamkhach.huongdan') }}" class="btn btn-outline-danger btn-sm fw-bold">
                <i class="bi bi-info-circle"></i> XEM QUY ĐỊNH
            </a>
        </div>


        <form action="{{ route('thamkhach.store_public') }}" method="POST">
            @csrf

            <!-- PHẦN 1: THÔNG TIN QUÂN NHÂN ĐƯỢC THĂM -->
            <div class="section-title">
                <span>I. THÔNG TIN ĐỒNG CHÍ ĐƯỢC THĂM</span>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-8">
                    <label for="ten_dong_chi">Họ và tên đồng chí:</label>
                    <input type="text" name="ten_dong_chi" id="ten_dong_chi"
                        class="form-control @error('ten_dong_chi') is-invalid @enderror"
                        value="{{ old('ten_dong_chi') }}" placeholder="Ví dụ: Nguyễn Văn A">
                    @error('ten_dong_chi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="nam_sinh_dong_chi">Năm sinh:</label>
                    <input type="number" name="nam_sinh_dong_chi" id="nam_sinh_dong_chi"
                        class="form-control @error('nam_sinh_dong_chi') is-invalid @enderror"
                        value="{{ old('nam_sinh_dong_chi') }}" placeholder="2002">
                    @error('nam_sinh_dong_chi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- PHẦN 2: THÔNG TIN NGƯỜI ĐẾN THĂM -->
            <div class="section-title">
                <span>II. THÔNG TIN NGƯỜI ĐẾN THĂM (ĐẠI DIỆN)</span>
            </div>
            <div class="row g-3">
                <div class="col-md-7">
                    <label for="ho_ten_khach">Họ và tên người thăm:</label>
                    <input type="text" name="ho_ten_khach" id="ho_ten_khach"
                        class="form-control @error('ho_ten_khach') is-invalid @enderror"
                        value="{{ old('ho_ten_khach') }}" placeholder="Nhập họ tên người đại diện">
                    @error('ho_ten_khach')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-5">
                    <label for="quan_he_khach">Mối quan hệ:</label>
                    <input name="quan_he_khach" id="quan_he_khach"
                        class="form-control @error('quan_he_khach') is-invalid @enderror"
                        value="{{ old('quan_he_khach') }}" placeholder="Bố, mẹ, vợ...">
                    @error('quan_he_khach')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="so_luong_nguoi">Số người đi cùng:</label>
                    <input type="number" name="so_luong_nguoi" id="so_luong_nguoi"
                        class="form-control @error('so_luong_nguoi') is-invalid @enderror"
                        value="{{ old('so_luong_nguoi', 1) }}" min="1">
                    @error('so_luong_nguoi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-8">
                    <label for="sdt_khach">Số điện thoại liên hệ:</label>
                    <input type="tel" name="sdt_khach" id="sdt_khach"
                        class="form-control @error('sdt_khach') is-invalid @enderror" value="{{ old('sdt_khach') }}"
                        placeholder="Nhập số điện thoại">
                    @error('sdt_khach')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12">
                    <label for="cccd_khach">Số Căn cước công dân:</label>
                    <input type="text" name="cccd_khach" id="cccd_khach"
                        class="form-control @error('cccd_khach') is-invalid @enderror" value="{{ old('cccd_khach') }}"
                        placeholder="Nhập 12 số CCCD">
                    @error('cccd_khach')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- PHẦN 3: THỜI GIAN ĐẾN -->
            <div class="section-title mt-4">
                <span>III. THỜI GIAN DỰ KIẾN ĐẾN</span>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="ngay_den_tham">Ngày đến thăm:</label>
                    <input type="date" name="ngay_den_tham" id="ngay_den_tham"
                        class="form-control @error('ngay_den_tham') is-invalid @enderror"
                        value="{{ old('ngay_den_tham', date('Y-m-d')) }}">
                    @error('ngay_den_tham')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="gio_den_tham">Giờ đến thăm (dự kiến):</label>
                    <input type="time" name="gio_den_tham" id="gio_den_tham"
                        class="form-control @error('gio_den_tham') is-invalid @enderror"
                        value="{{ old('gio_den_tham', date('H:i')) }}">
                    @error('gio_den_tham')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-12">
                    <label for="ghi_chu">Ghi chú thêm:</label>
                    <textarea name="ghi_chu" id="ghi_chu" class="form-control" rows="3">{{ old('ghi_chu') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-submit">Gửi Đăng Ký Thăm Thân</button>
        </form>
    </div>
</div>

@include('thamkhachs.layouts.footer')
@include('thamkhachs.modal-hd')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Khởi tạo và hiển thị Modal ngay khi load trang
        var instructionModal = new bootstrap.Modal(document.getElementById('instructionModal'), {
            keyboard: false,
            backdrop: 'static' // Bắt buộc người dùng phải đọc và nhấn nút mới đóng được
        });
        instructionModal.show();
    });
</script>
