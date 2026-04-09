<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - TRUY CẬP BỊ CHẶN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #2b302a;
            /* Màu xanh rêu đậm quân đội */
            color: #d4d7d2;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        .error-container {
            text-align: center;
            border: 2px solid #4b5348;
            padding: 50px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 5px;
            max-width: 600px;
            position: relative;
        }

        /* Hiệu ứng khung ngắm quân sự */
        .error-container::before {
            content: "";
            position: absolute;
            top: 10px;
            left: 10px;
            width: 40px;
            height: 40px;
            border-top: 4px solid #cc0000;
            border-left: 4px solid #cc0000;
        }

        .error-container::after {
            content: "";
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: 40px;
            height: 40px;
            border-bottom: 4px solid #cc0000;
            border-right: 4px solid #cc0000;
        }

        .error-code {
            font-size: 100px;
            font-weight: bold;
            color: #cc0000;
            /* Màu đỏ cảnh báo */
            line-height: 1;
            margin-bottom: 10px;
            letter-spacing: 5px;
        }

        .restricted-text {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            color: #f1c40f;
            /* Màu vàng phù hiệu */
            margin-bottom: 20px;
            border-bottom: 1px solid #4b5348;
            padding-bottom: 10px;
        }

        .message {
            font-size: 16px;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn-military {
            background-color: #4b6043;
            color: white;
            border: 1px solid #5d7454;
            padding: 10px 25px;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 1px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-military:hover {
            background-color: #3a4a34;
            color: #f1c40f;
            border-color: #f1c40f;
        }

        .military-icon {
            font-size: 50px;
            margin-bottom: 20px;
            color: #cc0000;
        }
    </style>
</head>

<body>

    <div class="error-container shadow-lg">
        <div class="military-icon">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <div class="error-code">403</div>
        <div class="restricted-text">KHU VỰC HẠN CHẾ TRUY CẬP</div>
        <div class="message">
            BÁO CÁO: Tài khoản của đồng chí không đủ thẩm quyền để truy cập vào mục này.
            Mọi hành vi truy cập trái phép sẽ được ghi lại trong nhật ký hệ thống.
            <br>
            <small class="text-secondary mt-2 d-block">Vui lòng liên hệ Chỉ huy hoặc Quản trị viên nếu đây là một nhầm
                lẫn.</small>
        </div>
        <a href="{{ url('/') }}" class="btn-military">
            <i class="bi bi-arrow-left-circle"></i> Quay lại vị trí
        </a>
    </div>

</body>

</html>
