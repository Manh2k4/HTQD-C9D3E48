<!-- Modal Hướng dẫn & Quy định -->
<div class="modal fade" id="instructionModal" tabindex="-1" aria-labelledby="instructionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-army">
            <div class="modal-header bg-army text-white">
                <h5 class="modal-title w-100 text-center fw-bold text-uppercase" id="instructionModalLabel">
                    <i class="bi bi-shield-lock-fill"></i> Quy định & Hướng dẫn thăm thân
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <img src="{{ asset('img/logo_e48-removebg-preview.png') }}" alt="Logo" style="height: 70px;">
                    <h6 class="mt-2 fw-bold text-army">ĐẠI ĐỘI 9 - TIỂU ĐOÀN 3 - TRUNG ĐOÀN 48</h6>
                </div>

                <div class="row">
                    <!-- Mục 1: Giấy tờ & Thủ tục -->
                    <div class="col-md-6 mb-3">
                        <div class="rule-box">
                            <h6><i class="bi bi-card-checklist"></i> Giấy tờ tùy thân</h6>
                            <ul>
                                <li>Bắt buộc mang theo <strong>Căn cước công dân</strong> (bản gốc).</li>
                                <li>Xuất trình giấy tờ tại Cổng Vệ binh để làm thủ tục đăng ký.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Mục 2: Trang phục -->
                    <div class="col-md-6 mb-3">
                        <div class="rule-box">
                            <h6><i class="bi bi-person-badge"></i> Tác phong, trang phục</h6>
                            <ul>
                                <li>Trang phục <strong>lịch sự, chỉnh tề</strong>, kín đáo.</li>
                                <li>Không mặc váy ngắn, quần đùi, áo hở hang khi vào đơn vị.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Mục 3: An ninh -->
                    <div class="col-md-6 mb-3">
                        <div class="rule-box danger">
                            <h6><i class="bi bi-exclamation-octagon"></i> Cấm mang theo</h6>
                            <ul>
                                <li>Vũ khí, vật liệu cháy nổ, chất dễ cháy.</li>
                                <li>Rượu, bia, chất kích thích, thuốc lá điện tử.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Mục 4: Quy định khu vực -->
                    <div class="col-md-6 mb-3">
                        <div class="rule-box">
                            <h6><i class="bi bi-camera-reels"></i> Bí mật quân sự</h6>
                            <ul>
                                <li><strong>Tuyệt đối không</strong> quay phim, chụp ảnh trong đơn vị.</li>
                                <li>Không đi lại tự ý ngoài khu vực tiếp khách quy định.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="alert alert-army-light mt-2 mb-0">
                    <small>
                        <i class="bi bi-info-circle-fill"></i> <strong>Lưu ý:</strong> Quý khách vui lòng chấp hành
                        nghiêm hướng dẫn của cán bộ chỉ huy. Mọi hành vi vi phạm quy định sẽ bị từ chối tiếp
                        đón. <a href="{{route('thamkhach.huongdan')}}">Chi tiết</a>
                    </small>
                </div>
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" class="btn btn-army px-5 fw-bold" data-bs-dismiss="modal">TÔI ĐÃ HIỂU VÀ ĐỒNG
                    Ý</button>
            </div>
        </div>
    </div>
</div>
<style>
    /* Màu sắc quân đội */
    :root {
        --army-primary: #2d3921;
        --army-secondary: #4b5320;
        --army-danger: #8b0000;
    }

    .bg-army {
        background-color: var(--army-primary) !important;
    }

    .text-army {
        color: var(--army-primary);
    }

    .border-army {
        border: 2px solid var(--army-primary);
    }

    .btn-army {
        background-color: var(--army-primary);
        color: white;
        border-radius: 50px;
        transition: 0.3s;
    }

    .btn-army:hover {
        background-color: var(--army-secondary);
        color: #fff;
    }

    /* Rule box chuyên nghiệp */
    .rule-box {
        border-left: 4px solid var(--army-secondary);
        background: #f9fdf4;
        padding: 15px;
        height: 100%;
        border-radius: 0 8px 8px 0;
    }

    .rule-box h6 {
        font-weight: bold;
        color: var(--army-secondary);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .rule-box ul {
        margin-bottom: 0;
        padding-left: 20px;
        font-size: 0.9rem;
    }

    .rule-box.danger {
        border-left-color: var(--army-danger);
        background: #fff5f5;
    }

    .rule-box.danger h6 {
        color: var(--army-danger);
    }

    .alert-army-light {
        background-color: #e9edde;
        border: 1px dashed var(--army-secondary);
        color: var(--army-primary);
    }

    /* Responsive cho điện thoại */
    @media (max-width: 576px) {
        .modal-title {
            font-size: 1rem;
        }

        .rule-box {
            padding: 10px;
        }
    }
</style>
