<style>
    :root {
        --mil-green-dark: #1b3224;
        /* Xanh quân đội đậm */
        --mil-green-light: #2d5a27;
        --mil-yellow: #f1c40f;
        --mil-red: #c0392b;
        --text-light: #ecf0f1;
        --bg-gray: #f4f4f4;
    }

    body.auth-page {
        margin: 0;
        padding: 0;
        font-family: 'Roboto', sans-serif;
        background-color: var(--bg-gray);
        background-image: url('{{ asset('img/back.png') }}');
        /* Pattern tinh tế */
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }

    .main-container {
        width: 100%;
        max-width: 1000px;
        padding: 20px;
    }

    /* Card chính */
    .auth-card {
        display: flex;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        min-height: 600px;
    }

    /* Cột Ảnh bên trái */
    .auth-side-image {
        flex: 1.2;
        background-image: url('{{ asset('img/image.png') }}');
        /* Hình ảnh bộ đội/đơn vị */
        background-size: cover;
        background-position: center;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        text-align: center;
    }

    .auth-side-image .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(27, 50, 36, 0.9), rgba(45, 90, 39, 0.7));
    }

    .side-content {
        position: relative;
        z-index: 1;
        padding: 40px;
    }

    .side-content h1 {
        font-family: 'Montserrat', sans-serif;
        font-size: 2rem;
        letter-spacing: 2px;
        margin-bottom: 10px;
        color: var(--mil-yellow);
    }

    /* Cột Form bên phải */
    .auth-form-container {
        flex: 1;
        padding: 50px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .form-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .star-icon {
        color: var(--mil-yellow);
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .form-header h2 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        color: var(--mil-green-dark);
        margin: 0;
    }

    .form-header p {
        color: #666;
        font-size: 0.9rem;
    }

    /* Form Elements */
    .mil-form .form-group {
        margin-bottom: 20px;
    }

    .mil-form label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--mil-green-dark);
        font-size: 0.85rem;
        text-transform: uppercase;
    }

    .mil-form input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.3s;
        box-sizing: border-box;
    }

    .mil-form input:focus {
        border-color: var(--mil-green-light);
        outline: none;
        box-shadow: 0 0 8px rgba(45, 90, 39, 0.2);
    }

    .input-wrapper {
        position: relative;
    }

    .toggle-pass {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #999;
        cursor: pointer;
    }

    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        font-size: 0.85rem;
    }

    .forgot-link {
        color: var(--mil-red);
        text-decoration: none;
    }

    /* Nút bấm kiểu quân đội */
    .btn-mil-primary {
        width: 100%;
        padding: 14px;
        background-color: var(--mil-green-dark);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 700;
        letter-spacing: 1px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-mil-primary:hover {
        background-color: var(--mil-green-light);
    }

    .btn-mil-outline {
        display: block;
        text-align: center;
        padding: 12px;
        border: 2px solid var(--mil-green-dark);
        color: var(--mil-green-dark);
        text-decoration: none;
        border-radius: 6px;
        font-weight: 700;
        margin-top: 10px;
    }

    .form-footer {
        margin-top: 25px;
        text-align: center;
        font-size: 0.9rem;
    }

    .form-footer a {
        color: var(--mil-green-light);
        font-weight: 700;
        text-decoration: none;
    }

    .error-msg {
        color: var(--mil-red);
        font-size: 0.75rem;
        margin-top: 5px;
        display: block;
    }

    /* Đăng ký grid */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .reg-terms {
        font-size: 0.75rem;
        color: #777;
        font-style: italic;
        margin-bottom: 20px;
        border-left: 3px solid var(--mil-yellow);
        padding-left: 10px;
    }

    /* RESPONSIVE */
    @media (max-width: 850px) {
        .auth-card {
            flex-direction: column;
            max-width: 500px;
            margin: auto;
            min-height: auto;
        }

        .auth-side-image {
            display: none;
            /* Ẩn ảnh trên mobile */
        }

        .auth-form-container {
            padding: 40px 30px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .auth-form-container {
            padding: 30px 20px;
        }

        .form-header h2 {
            font-size: 1.5rem;
        }
    }
</style>
