<style>
    :root {
        --army-green: #1b4332;
        --army-green-light: #2d6a4f;
        --military-red: #a4161a;
        --sidebar-width: 260px;
        --sidebar-collapsed-width: 70px;
        --topbar-height: 70px;
        /* Định nghĩa chiều cao cố định cho Topbar */
    }

    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f0f2f5;
        overflow-x: hidden;
    }

    /* Sidebar Styles - Giữ nguyên fixed */
    #sidebar {
        width: var(--sidebar-collapsed-width);
        height: 100vh;
        background: var(--army-green);
        transition: all 0.3s ease;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1050;
        /* Cao hơn Topbar một chút */
        box-shadow: 4px 0 10px rgba(0, 0, 0, 0.1);
    }

    #sidebar.active {
        width: var(--sidebar-width);
    }

    /* Topbar Styles - CẢI THIỆN ĐỂ CỐ ĐỊNH */
    .topbar {
        position: fixed;
        /* Cố định */
        top: 0;
        right: 0;
        z-index: 1000;
        height: var(--topbar-height);
        background: white;
        padding: 0 25px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        /* Chiều rộng mặc định khi sidebar thu gọn */
        width: calc(100% - var(--sidebar-collapsed-width));
        transition: all 0.3s ease;
    }

    /* Khi sidebar mở rộng, topbar phải thu hẹp lại tương ứng */
    #content.active .topbar {
        width: calc(100% - var(--sidebar-width));
    }

    /* Main Content Styles */
    #content {
        width: calc(100% - var(--sidebar-collapsed-width));
        margin-left: var(--sidebar-collapsed-width);
        transition: all 0.3s ease;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    #content.active {
        width: calc(100% - var(--sidebar-width));
        margin-left: var(--sidebar-width);
    }

    /* ĐẨY NỘI DUNG XUỐNG ĐỂ KHÔNG BỊ TOPBAR ĐÈ LÊN */
    main {
        margin-top: var(--topbar-height);
        padding: 25px;
        flex: 1;
    }

    /* --- CÁC STYLE KHÁC GIỮ NGUYÊN --- */
    .army-title {
        color: var(--army-green);
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-size: 1.2rem;
    }

    .table-container {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        border-top: 5px solid var(--army-green);
    }

    .avatar-sm {
        width: 45px;
        height: 45px;
        object-fit: cover;
        border: 2px solid var(--army-green-light);
    }

    /* Hiệu ứng ẩn chữ khi Sidebar đóng */
    #sidebar:not(.active) .sidebar-header h5,
    #sidebar:not(.active) ul li a span {
        display: none;
    }

    #sidebar:not(.active) ul li a {
        text-align: center;
        padding: 15px 0;
    }

    #sidebar:not(.active) ul li a i {
        margin-right: 0;
        font-size: 1.5rem;
    }

    #sidebar:not(.active) .sidebar-header {
        justify-content: center !important;
    }

    #sidebar:not(.active) .sidebar-header i {
        margin-right: 0 !important;
    }

    #sidebar .sidebar-header {
        padding: 20px 15px;
        background: rgba(0, 0, 0, 0.2);
        overflow: hidden;
        white-space: nowrap;
    }

    #sidebar ul.components {
        padding: 20px 0;
    }

    #sidebar ul li a {
        padding: 15px 25px;
        font-size: 1.1em;
        display: block;
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        white-space: nowrap;
        transition: 0.3s;
    }

    #sidebar ul li a i {
        margin-right: 20px;
        font-size: 1.3rem;
    }

    #sidebar ul li a:hover,
    #sidebar ul li.active>a {
        color: #fff;
        background: var(--military-red);
    }

    .navbar {
        border-bottom: 1px solid #eee;
    }

    .dropdown-menu {
        min-width: 220px;
        border-radius: 12px;
    }

    .dropdown-item {
        border-radius: 8px;
        margin: 0 8px;
        width: auto;
    }

    .dropdown-item:hover {
        background-color: #f8f9fa;
        color: #0d6efd;
    }

    .dropdown-item i {
        font-size: 1.1rem;
    }

    /* Hiệu ứng mượt khi mở dropdown */
    .dropdown-menu.show {
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
