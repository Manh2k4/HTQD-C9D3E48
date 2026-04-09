<!DOCTYPE html>
<html lang="vi">

<head>
    @include('partials.header')
</head>

<body>

    <div class="wrapper d-flex">
        <!-- Sidebar -->
        @include('partials.sidebar')

        <!-- Page Content Holder -->
        <div id="content">
            <!-- Topbar -->
            <nav class="topbar d-flex justify-content-between align-items-center">
                <button type="button" id="sidebarCollapse" class="btn btn-outline-dark border-0">
                    <i class="bi bi-list fs-4"></i>
                </button>

                <h4 class="army-title m-0" style="">ĐẠI ĐỘI 9</h4>

                <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-2">
                    <div class="container-fluid px-4">

                        <!-- Nút toggle cho Mobile -->
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#userNavbar">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse justify-content-end" id="userNavbar">
                            <ul class="navbar-nav">
                                @auth
                                    <!-- Nếu đã đăng nhập: Hiển thị Dropdown tài khoản -->
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                                            id="navbarDropdown" role="button" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <!-- Icon người dùng hoặc Avatar -->
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 35px; height: 35px;">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                            <div class="d-none d-sm-block text-start">
                                                <p class="mb-0 fw-bold lh-1 text-dark">
                                                    {{ Auth::user()->full_name_with_rank }}</p>
                                                <small class="text-muted"
                                                    style="font-size: 0.75rem;">{{ Auth::user()->role->name }}</small>
                                            </div>
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2"
                                            aria-labelledby="navbarDropdown">
                                            <li class="px-3 py-2 border-bottom mb-2">
                                                <p class="mb-0 fw-bold">{{ Auth::user()->name }}</p>
                                                <p class="mb-0 small text-muted">{{ Auth::user()->email }}</p>
                                        </ul>
                                    </li>
                                @endauth

                                @guest
                                    <!-- Nếu chưa đăng nhập: Hiện nút Đăng nhập -->
                                    <li class="nav-item">
                                        <a class="btn btn-outline-primary fw-bold" href="{{ route('login') }}">
                                            <i class="bi bi-box-arrow-in-right"></i> ĐĂNG NHẬP
                                        </a>
                                    </li>
                                @endguest
                            </ul>
                        </div>
                    </div>
                </nav>
            </nav>

            <!-- Main Content Area -->
            <main class="p-4">
                @yield('content')
            </main>

            <!-- Footer -->
            @include('partials.footer')
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- JQuery (Cần cho hiệu ứng mượt hơn) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#sidebarCollapse').on('click', function() {
                $('#sidebar, #content').toggleClass('active');
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
