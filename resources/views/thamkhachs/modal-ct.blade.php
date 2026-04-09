<!-- Modal Xem chi tiết -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold text-uppercase"><i class="bi bi-person-lines-fill me-2"></i>Chi tiết lượt
                    thăm khách</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <!-- Section: Người đến thăm -->
                    <div class="col-12">
                        <h6 class="text-success fw-bold border-bottom pb-2 mb-3">I. THÔNG TIN NGƯỜI ĐẾN THĂM</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Họ và tên:</span>
                            <span class="fw-bold" id="detail-khach"></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Mối quan hệ:</span>
                            <span class="badge bg-info-subtle text-info border border-info-subtle"
                                id="detail-quanhe"></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Số điện thoại:</span>
                            <span class="fw-bold text-primary" id="detail-sdt"></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Số CCCD:</span>
                            <span id="detail-cccd"></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Số lượng người:</span>
                            <span><strong id="detail-soluong"></strong> người</span>
                        </div>
                    </div>

                    <!-- Section: Quân nhân được thăm -->
                    <div class="col-12">
                        <h6 class="text-danger fw-bold border-bottom pb-2 mb-3">II. QUÂN NHÂN ĐƯỢC THĂM</h6>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Họ và tên đồng chí:</span>
                            <span class="fw-bold text-danger" id="detail-dongchi"></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Đơn vị:</span>
                            <span id="detail-donvi"></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Năm sinh:</span>
                            <span id="detail-namsinh"></span>
                        </div>
                    </div>

                    <!-- Section: Thời gian & Ghi chú -->
                    <div class="col-12">
                        <h6 class="text-dark fw-bold border-bottom pb-2 mb-3">III. THỜI GIAN & GHI CHÚ</h6>
                        <div class="bg-light p-3 rounded">
                            <div class="mb-2"><strong>Thời gian:</strong> <span id="detail-thoigian"></span></div>
                            <div class="mb-0"><strong>Ghi chú:</strong> <br> <small class="text-muted fst-italic"
                                    id="detail-ghichu"></small></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>
