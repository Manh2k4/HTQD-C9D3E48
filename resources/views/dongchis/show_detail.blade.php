<div class="p-0 border-0">
    <div class="row g-0">
        <!-- CỘT TRÁI: NHẬN DIỆN & CHỈ SỐ (Sidebar CV) -->
        <div class="col-md-4 bg-light border-end p-4 text-center">
            <div class="position-relative d-inline-block mb-4">
                <img src="{{ $dongchi->anh_dai_dien_url }}" class="img-thumbnail shadow-lg"
                    style="width: 190px; height: 260px; object-fit: cover; border: 4px solid #1b4332; border-radius: 8px;">
                <div class="position-absolute bottom-0 end-0 bg-danger text-white rounded-circle p-2 shadow"
                    style="transform: translate(20%, 20%);">
                    <i class="bi bi-shield-shaded fs-5"></i>
                </div>
            </div>

            <h3 class="text-uppercase fw-bold text-dark mb-1">{{ $dongchi->ho_ten }}</h3>
            <div class="badge bg-army-green fs-6 mb-3 px-4 py-2" style="background-color: #1b4332;">
                {{ $dongchi->cap_bac }}</div>
            <h5 class="text-danger fw-bold mb-4 text-uppercase small">{{ $dongchi->chuc_vu }}</h5>

            <div class="text-start mt-4 px-2">
                <div class="mb-3 d-flex align-items-center">
                    <div class="bg-white shadow-sm rounded p-2 me-3 text-success"><i class="bi bi-building"></i></div>
                    <div><small class="text-muted d-block small-caps">Đơn
                            vị</small><strong>{{ strtoupper($dongchi->don_vi) }}</strong></div>
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <div class="bg-white shadow-sm rounded p-2 me-3 text-primary"><i class="bi bi-mortarboard"></i>
                    </div>
                    <div><small class="text-muted d-block">Trình độ văn
                            hóa</small><strong>{{ $dongchi->hoc_van }}</strong></div>
                </div>
                <div class="mb-3 d-flex align-items-center">
                    <div class="bg-white shadow-sm rounded p-2 me-3 text-danger"><i class="bi bi-heart-pulse"></i></div>
                    <div><small class="text-muted d-block">Loại sức khỏe</small><strong class="text-danger">Loại 1
                            (N/A)</strong></div>
                </div>
            </div>

            <hr class="my-4">

            <div class="text-start px-2">
                <h6 class="fw-bold text-uppercase mb-3 small" style="color: #1b4332;">Sở thích & Sở trường</h6>
                <p class="small text-muted mb-1"><i class="bi bi-check2-circle me-2 text-success"></i>Bóng đá, Đọc sách
                    (N/A)</p>
                <p class="small text-muted"><i class="bi bi-check2-circle me-2 text-success"></i>Bắn súng, Võ thuật
                    (N/A)</p>
            </div>
        </div>

        <!-- CỘT PHẢI: CHI TIẾT QUÁ TRÌNH (Main Content) -->
        <div class="col-md-8 p-4 bg-white">
            <!-- PHẦN 1: LÝ LỊCH TRÍCH NGANG -->
            <section class="mb-4">
                <h6 class="section-title"><i class="bi bi-person-lines-fill"></i> Lý lịch trích ngang</h6>
                <div class="row g-3 px-3">
                    <div class="col-6"><span class="text-muted small">Ngày sinh:</span>
                        <br><strong>{{ $dongchi->ngay_sinh?->format('d/m/Y') }}</strong>
                    </div>
                    <div class="col-6"><span class="text-muted small">Dân tộc / Tôn giáo:</span>
                        <br><strong>{{ $dongchi->dan_toc }} / {{ $dongchi->ton_giao }}</strong>
                    </div>

                    <!-- CHUYỂN THÀNH COL-12 ĐỂ KHÔNG BỊ TRÀN -->
                    <div class="col-12 border-top pt-2"><span class="text-muted small">Quê quán:</span>
                        <br><strong>{{ $dongchi->que_quan }}</strong>
                    </div>
                    <div class="col-12 border-top pt-2"><span class="text-muted small">Nơi ĐKHKTT:</span>
                        <br><strong>{{ $dongchi->noi_dk_hktt }}</strong>
                    </div>
                </div>
            </section>

            <!-- PHẦN 2: CHÍNH TRỊ - ĐẢNG ĐOÀN -->
            <section class="mb-4">
                <h6 class="section-title"><i class="bi bi-shield-check"></i> Thông tin chính trị</h6>
                <div class="row g-3 px-3">
                    <div class="col-6"><span class="text-muted small">Phân loại:</span> <br>
                        <span class="badge {{ $dongchi->loai_chinh_tri == 'Đảng' ? 'bg-danger' : 'bg-info' }} px-3">
                            {{ $dongchi->loai_chinh_tri }} viên
                        </span>
                    </div>
                    <div class="col-6"><span class="text-muted small">Ngày vào {{ $dongchi->loai_chinh_tri }}:</span>
                        <br>
                        <strong>{{ $dongchi->ngay_vao_dang_doan?->format('d/m/Y') ?? 'N/A' }}</strong>
                    </div>
                </div>
            </section>

            <!-- PHẦN 3: QUÁ TRÌNH CÔNG TÁC (TIMELINE) -->
            <section class="mb-4">
                <h6 class="section-title"><i class="bi bi-clock-history"></i> Quá trình công tác</h6>
                <div class="ms-3 border-start ps-4 position-relative py-1">
                    <div class="mb-3 position-relative">
                        <span class="dot-timeline bg-success"></span>
                        <small class="text-primary fw-bold">Hiện tại</small>
                        <p class="mb-0 small fw-bold">{{ $dongchi->chuc_vu }} - Đại đội 9, Tiểu đoàn 3</p>
                    </div>
                    <div class="mb-0 position-relative">
                        <span class="dot-timeline bg-secondary"></span>
                        <small class="text-muted">Trước đó (N/A)</small>
                        <p class="mb-0 small text-muted italic">Thông tin lịch sử công tác chưa được cập nhật.</p>
                    </div>
                </div>
            </section>

            <!-- PHẦN 4: THÀNH TÍCH & KỶ LUẬT (GRID) -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <h6 class="section-title bg-primary bg-opacity-10 text-primary"><i class="bi bi-trophy"></i> Thành
                        tích</h6>
                    <ul class="small mt-2 list-unstyled px-2">
                        <li><i class="bi bi-award text-warning me-2"></i>Chiến sĩ tiên tiến (N/A)</li>
                        <li><i class="bi bi-award text-warning me-2"></i>Giấy khen Đại đội (N/A)</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="section-title bg-danger bg-opacity-10 text-danger"><i
                            class="bi bi-exclamation-octagon"></i> Kỷ luật</h6>
                    <div class="p-2 bg-light rounded small text-muted italic">Không có thông tin kỷ luật (N/A)</div>
                </div>
            </div>

            <!-- PHẦN 5: GIA ĐÌNH -->
            <section>
                <h6 class="section-title"><i class="bi bi-people"></i> Liên hệ thân nhân</h6>
                <div class="bg-light p-3 rounded">
                    <div class="row small g-2">
                        <!-- CHUYỂN BỐ VÀ MẸ MỖI NGƯỜI 1 DÒNG (COL-12) -->
                        <div class="col-12">
                            <i class="bi bi-person-fill text-muted"></i> <strong>Họ tên Bố:</strong>
                            {{ $dongchi->ho_ten_bo }}
                            <span class="text-muted ms-1">(Sinh năm: {{ $dongchi->nam_sinh_bo }})</span>
                        </div>
                        <div class="col-12 border-top pt-2">
                            <i class="bi bi-person-fill text-muted"></i> <strong>Họ tên Mẹ:</strong>
                            {{ $dongchi->ho_ten_me }}
                            <span class="text-muted ms-1">(Sinh năm: {{ $dongchi->nam_sinh_me }})</span>
                        </div>
                        <div class="col-12 border-top pt-2 text-primary fw-bold">
                            <i class="bi bi-telephone-fill me-2"></i>SĐT:
                            {{ $dongchi->sdt_gia_dinh ?? 'Chưa cập nhật' }}
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<style>
    /* 1. KHAI BÁO BIẾN & CẤU HÌNH CHUNG */
    :root {
        --army-green: #1b4332;
        --army-light: #f8f9fa;
        --army-border: #dee2e6;
        --military-red: #a4161a;
        --text-dark: #212529;
        --text-muted: #6c757d;
    }

    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

    body {
        font-family: 'Roboto', Arial, sans-serif;
        color: var(--text-dark);
        line-height: 1.5;
        background: #fff !important;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* 2. HỆ THỐNG LƯỚI TỰ ĐỊNH NGHĨA (CHỐNG TRÀN) */
    .cv-row {
        display: flex;
        flex-wrap: nowrap;
        /* Ép không xuống hàng ở khung lớn */
        width: 100%;
        border: 1px solid var(--army-border);
        border-radius: 8px;
        overflow: hidden;
    }

    .cv-left {
        width: 30%;
        background-color: var(--army-light) !important;
        border-right: 1px solid var(--army-border);
        padding: 25px 15px;
        text-align: center;
        flex-shrink: 0;
    }

    .cv-right {
        width: 70%;
        padding: 25px;
        background-color: #ffffff !important;
    }

    /* 3. THÀNH PHẦN NỘI DUNG */
    .section-title {
        background-color: var(--army-light) !important;
        color: var(--army-green) !important;
        padding: 8px 12px;
        font-weight: bold;
        text-transform: uppercase;
        border-left: 5px solid var(--army-green) !important;
        font-size: 10pt;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        width: 100%;
    }

    /* FIX LỖI TRÀN CHỮ: Quan trọng nhất */
    .info-label {
        color: var(--text-muted);
        font-size: 0.85rem;
        display: block;
        margin-bottom: 2px;
    }

    .info-value {
        font-weight: bold;
        display: block;
        word-break: break-word;
        /* Tự ngắt từ khi quá dài */
        overflow-wrap: break-word;
        white-space: normal !important;
        color: var(--text-dark);
    }

    .border-top-army {
        border-top: 1px solid var(--army-border);
        padding-top: 8px;
        margin-top: 8px;
    }

    /* 4. TIMELINE (QUÁ TRÌNH CÔNG TÁC) */
    .timeline-container {
        margin-left: 20px;
        border-left: 2px solid var(--army-border);
        padding-left: 20px;
        position: relative;
    }

    .dot-timeline {
        position: absolute;
        left: -7px;
        top: 5px;
        width: 12px;
        height: 12px;
        background-color: #198754 !important;
        border-radius: 50%;
        border: 2px solid #fff !important;
        box-shadow: 0 0 0 1px #198754;
    }

    /* 5. CÁC THÀNH PHẦN KHÁC */
    .img-profile {
        width: 170px;
        height: 230px;
        object-fit: cover;
        border: 4px solid var(--army-green) !important;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .badge-army {
        background-color: var(--army-green) !important;
        color: #fff !important;
        padding: 5px 12px;
        border-radius: 4px;
        font-size: 0.9rem;
        display: inline-block;
    }

    .text-danger-army {
        color: var(--military-red) !important;
        font-weight: bold;
    }

    /* 6. CẤU HÌNH IN ẤN (A4 CHUẨN) */
    @page {
        size: A4;
        margin: 1.5cm;
        /* Lề vừa đủ để máy in không cắt chữ */
    }

    @media print {
        body {
            font-size: 11pt;
        }

        .no-print {
            display: none !important;
        }

        .cv-row {
            border: 1px solid #333;
        }

        /* In đậm viền hơn một chút khi ra giấy */

        /* Đảm bảo chia cột vẫn đúng trên trình duyệt cũ */
        .row {
            display: flex !important;
            flex-direction: row !important;
        }

        .col-6 {
            width: 50% !important;
            float: left;
        }

        .col-12 {
            width: 100% !important;
            float: left;
        }
    }
</style>
