@include('thamkhachs.layouts.header')

<style>
    :root {
        --military-green: #1a3a1a;
        --army-dark: #122612;
        --gold-medal: #f1c40f;
    }

    body {
        background-color: #f4f7f4;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Header đặc trưng quân đội */
    .military-header {
        background: linear-gradient(rgba(26, 58, 26, 0.9), rgba(26, 58, 26, 0.9)),
            url('https://png.pngtree.com/thumb_back/fh260/background/20210207/pngtree-green-military-camouflage-background-image_557731.jpg');
        background-size: cover;
        color: white;
        padding: 40px 0;
        border-bottom: 5px solid var(--gold-medal);
        text-align: center;
        margin-bottom: 30px;
    }

    .military-header h1 {
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    /* Card nội dung */
    .info-card {
        background: white;
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
        overflow: hidden;
        transition: transform 0.3s;
    }

    .info-card:hover {
        transform: translateY(-5px);
    }

    .card-icon-box {
        background-color: var(--military-green);
        color: white;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .card-icon-box i {
        font-size: 2rem;
    }

    .card-icon-box h5 {
        margin: 0;
        text-transform: uppercase;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .card-body-content {
        padding: 25px;
    }

    .card-body-content ul {
        list-style: none;
        padding: 0;
    }

    .card-body-content ul li {
        padding: 10px 0;
        border-bottom: 1px border-light #eee;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .card-body-content ul li:last-child {
        border-bottom: none;
    }

    .card-body-content ul li i {
        color: var(--military-green);
        margin-top: 4px;
    }

    .highlight-time {
        background-color: #fff3cd;
        border-left: 5px solid var(--gold-medal);
        padding: 15px;
        border-radius: 5px;
        font-weight: bold;
        color: #856404;
    }

    .back-btn {
        background-color: var(--military-green);
        color: white;
        padding: 12px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: 0.3s;
        box-shadow: 0 4px 10px rgba(26, 58, 26, 0.3);
    }

    .back-btn:hover {
        background-color: var(--army-dark);
        color: var(--gold-medal);
        transform: scale(1.05);
    }
</style>

<!-- Header động -->
<div class="military-header">
    <div class="container">
        <p class="mb-2 text-uppercase fw-bold" style="color: var(--gold-medal)">Tiểu đoàn 3 - Đại đội 9</p>
        <h1>Quy định thăm khách</h1>
        <p class="mb-0 mt-3"><i class="bi bi-geo-alt"></i> Thanh Hóa, ngày 21 tháng 03 năm 2026</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <!-- 1. Thời gian (Quan trọng nhất cho lên đầu) -->
            <div class="info-card">
                <div class="card-icon-box">
                    <i class="bi bi-clock-history"></i>
                    <h5>Thời gian & Đối tượng</h5>
                </div>
                <div class="card-body-content">
                    <div class="highlight-time mb-4">
                        <i class="bi bi-info-circle-fill"></i> THỜI GIAN: Từ 09h00 - 15h00 (Chủ Nhật hàng tuần)
                    </div>
                    <div class="row">
                        <div class="col-md-6 border-end">
                            <p class="fw-bold text-success text-uppercase small">Đối tượng được thăm:</p>
                            <p>Bố, mẹ, vợ, chồng, con, anh chị em ruột hoặc người thân hợp pháp của chiến sĩ.</p>
                        </div>
                        <div class="col-md-6 ps-md-4">
                            <p class="fw-bold text-danger text-uppercase small">Lưu ý đặc biệt:</p>
                            <p class="small text-muted">Không tổ chức thăm gặp khi đơn vị đang huấn luyện, trực SSCĐ
                                hoặc có lệnh cấm trại.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Quy định với Thân nhân -->
            <div class="info-card">
                <div class="card-icon-box" style="background-color: #2d5a27;">
                    <i class="bi bi-person-check"></i>
                    <h5>Hướng dẫn dành cho Thân nhân</h5>
                </div>
                <div class="card-body-content">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="mb-0">
                                <li><i class="bi bi-check-circle-fill"></i> Phải mang theo CCCD/CMND bản gốc để đăng ký
                                    tại cổng gác.</li>
                                <li><i class="bi bi-check-circle-fill"></i> Đăng ký thông tin tại bàn tiếp khách cổng
                                    gác Lữ đoàn 241.</li>
                                <li><i class="bi bi-check-circle-fill"></i> Chỉ thăm gặp tại khu vực quy định (Tiểu đoàn
                                    24 - Lữ 241).</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="mb-0">
                                <li><i class="bi bi-x-circle-fill text-danger"></i> Tuyệt đối không mang rượu bia, vũ
                                    khí, chất cháy nổ.</li>
                                <li><i class="bi bi-x-circle-fill text-danger"></i> Không quay phim, chụp ảnh hoạt động
                                    của đơn vị.</li>
                                <li><i class="bi bi-x-circle-fill text-danger"></i> Không tự ý đưa chiến sĩ ra khỏi
                                    doanh trại.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Quy định với Chiến sĩ -->
            <div class="info-card">
                <div class="card-icon-box" style="background-color: #122612;">
                    <i class="bi bi-shield-shaded"></i>
                    <h5>Trách nhiệm của Chiến sĩ</h5>
                </div>
                <div class="card-body-content">
                    <ul>
                        <li><i class="bi bi-dot"></i> Phải báo cáo chỉ huy trực tiếp và được phép mới ra khu vực tiếp
                            khách.</li>
                        <li><i class="bi bi-dot"></i> Giữ gìn tác phong, lễ tiết quân nhân đúng mực khi đón tiếp thân
                            nhân.</li>
                        <li><i class="bi bi-dot"></i> Hết giờ thăm phải chủ động tiễn thân nhân và báo cáo trực ban.
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Nút hành động -->
            <div class="text-center mt-5">
                <a href="{{ route('thamkhach.create') }}" class="back-btn">
                    <i class="bi bi-arrow-left"></i> QUAY LẠI TRANG ĐĂNG KÝ
                </a>
            </div>

        </div>
    </div>
</div>

@include('thamkhachs.layouts.footer')
