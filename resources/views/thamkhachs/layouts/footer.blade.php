<footer>
    <div class="container">
        <div class="row g-4">
            <!-- Cột 1: Thông tin Đơn vị -->
            <div class="col-lg-4 col-md-6 unit-info">
                <img src="{{ asset('img/logo_e48-removebg-preview.png') }}" alt="Logo E48"
                    style="height: 80px; margin-bottom: 20px;">
                <h5 class="text-uppercase">Đại đội 9 - Tiểu đoàn 3</h5>
                <p class="text-white-50">Trung đoàn 48 - Sư đoàn 320</p>
                <div class="mt-4">
                    <h6 class="footer-title">Hỗ trợ kỹ thuật</h6>
                    <div class="contact-item">
                        <i class="bi bi-person-badge"></i>
                        <span>Quản trị viên: <strong>Tống Thiện Tâm</strong></span>
                    </div>
                    <div class="contact-item">
                        <i class="bi bi-telephone-outbound"></i>
                        <span>Điện thoại: <a href="tel:0921480367"
                                class="text-warning text-decoration-none fw-bold">0921.480.367</a></span>
                    </div>
                </div>
            </div>

            <!-- Cột 2: Vị trí địa lý -->
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-title">Vị trí đơn vị</h6>
                <div class="contact-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>
                        <strong>Khu A Sư đoàn 241</strong><br>
                        Thôn Xuân Quế, xã Quỳnh Lưu,<br>
                        huyện Nho Quan, tỉnh Ninh Bình
                    </span>
                </div>
                <p class="small text-white-50 mt-3">
                    <i class="bi bi-info-circle me-1"></i> Quý khách đi theo đường mòn Hồ Chí Minh hoặc Quốc lộ 12B để
                    đến đơn vị thuận tiện nhất.
                </p>
            </div>

            <!-- Cột 3: Bản đồ nhúng -->
            <div class="col-lg-4 col-12">
                <h6 class="footer-title">Chỉ đường Google Maps</h6>
                <div class="map-wrapper shadow-sm">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m24!1m12!1m3!1d1827.9859625842364!2d105.81190408362683!3d20.229150331983817!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m9!3e0!4m3!3m2!1d20.2302255!2d105.8132545!4m3!3m2!1d20.2293962!2d105.8126154!5e1!3m2!1svi!2s!4v1773844791515!5m2!1svi!2s"
                        style="border:0; width:100%; height:450px;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>

                <!-- Nút bấm chỉ đường trực tiếp -->
                <a href="https://www.google.com/maps/dir/?api=1&destination=20.2293962,105.8126154" target="_blank"
                    class="btn-directions">
                    <i class="bi bi-signpost-2-fill"></i> Mở Bản đồ & Chỉ đường
                </a>
            </div>
        </div>

        <!-- Dòng bản quyền dưới cùng -->
        <div class="copyright text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Cổng Đăng Ký Thăm Thân Điện Tử - Đại đội 9. Tất cả quyền được
                bảo lưu.</p>
            <p class="small text-uppercase mt-1" style="letter-spacing: 1px;">Kỷ luật là sức mạnh của quân đội</p>
        </div>
    </div>
</footer>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Lỗi nhập liệu',
            html: '{!! implode('<br>', $errors->all()) !!}',
            confirmButtonText: 'Tôi sẽ kiểm tra lại'
        });
    </script>
@endif
<style>
    /* Nâng cấp Footer */
    footer {
        background-color: #1a2314;
        /* Xanh quân đội đậm hơn để tạo chiều sâu */
        color: #ffffff;
        padding: 60px 0 30px;
        border-top: 4px solid #d4af37;
        /* Viền vàng đặc trưng */
    }

    footer .footer-title {
        color: #d4af37;
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 20px;
        font-size: 1.1rem;
        border-left: 4px solid #d4af37;
        padding-left: 15px;
    }

    footer .unit-info h5 {
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    footer .map-wrapper {
        border: 3px solid rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        overflow: hidden;
        height: 250px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    footer .map-wrapper iframe {
        width: 100%;
        height: 100%;
    }

    footer .contact-item {
        display: flex;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    footer .contact-item i {
        color: #d4af37;
        font-size: 1.2rem;
        margin-right: 15px;
        margin-top: 3px;
    }

    footer .copyright {
        margin-top: 50px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.85rem;
        color: #aaa;
    }

    /* Responsive cho bản đồ trên mobile */
    @media (max-width: 768px) {
        footer {
            text-align: center;
        }

        footer .footer-title {
            border-left: none;
            padding-left: 0;
        }

        footer .contact-item {
            justify-content: center;
        }

        footer .map-wrapper {
            height: 200px;
            margin-top: 20px;
        }
    }

    .btn-directions {
        background-color: #d4af37;
        /* Màu vàng Gold */
        color: #1a2314;
        font-weight: bold;
        text-transform: uppercase;
        width: 100%;
        border-radius: 8px;
        padding: 10px;
        margin-top: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
    }

    .btn-directions:hover {
        background-color: #f1c40f;
        color: #000;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.4);
    }

    .btn-directions i {
        font-size: 1.2rem;
        margin-right: 10px;
    }
</style>
