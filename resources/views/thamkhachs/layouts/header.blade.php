<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký thăm thân - Đại đội 9</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --army-green: #2d3921;
            --army-light: #4b5320;
            --gold-accent: #d4af37;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f2;
            color: #333;
            margin: 0;
            padding: 0;
        }

        /* Header chuyên nghiệp */
        header {
            background-image: linear-gradient(rgba(45, 57, 33, 0.8), rgba(45, 57, 33, 0.8)),
                url('{{ asset('img/image.png') }}');
            background-size: cover;
            background-position: center;
            padding: 20px 0;
            border-bottom: 4px solid var(--gold-accent);
            text-align: center;
        }

        header img {
            height: 100px;
            filter: drop-shadow(0 0 5px rgba(255, 255, 255, 0.5));
        }

        header h1 {
            color: #fff;
            text-transform: uppercase;
            font-weight: 700;
            margin-top: 15px;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            font-size: 1.8rem;
        }

        /* Form container */
        .content-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: -30px auto 50px;
            padding: 30px;
            max-width: 800px;
            border-top: 5px solid var(--army-green);
        }

        .section-title {
            color: var(--army-green);
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-bottom: 25px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
        }

        /* Tối ưu cho người già: Input to, Font to */
        label {
            font-weight: bold;
            font-size: 1.1rem;
            margin-bottom: 8px;
            color: #444;
        }

        .form-control {
            border: 2px solid #ddd;
            padding: 12px;
            font-size: 1.1rem;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: var(--army-light);
            box-shadow: 0 0 0 0.25rem rgba(75, 83, 32, 0.25);
        }

        .btn-submit {
            background-color: var(--army-green);
            color: white;
            padding: 15px 40px;
            font-size: 1.3rem;
            font-weight: bold;
            border-radius: 50px;
            border: none;
            width: 100%;
            transition: all 0.3s;
            text-transform: uppercase;
            margin-top: 20px;
        }

        .btn-submit:hover {
            background-color: #1a2314;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            color: #fff;
        }

        /* Footer */
        footer {
            background-color: var(--army-green);
            color: #ccc;
            padding: 30px 0;
            margin-top: auto;
        }

        footer .unit-name {
            color: #fff;
            font-weight: bold;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        footer img {
            height: 60px;
            opacity: 0.8;
            margin-bottom: 15px;
        }

        .contact-info {
            font-size: 0.95rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 15px;
            margin-top: 15px;
        }

        /* Responsive font size cho điện thoại */
        @media (max-width: 576px) {
            header h1 {
                font-size: 1.4rem;
            }

            .content-card {
                margin: -20px 15px 50px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="container">
            <img src="{{ asset('img/logo_e48-removebg-preview.png') }}" alt="Logo E48">
            <h1>Cổng Đăng Ký Thăm Thân</h1>
        </div>
    </header>
