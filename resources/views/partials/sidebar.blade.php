<nav id="sidebar">
    <div class="sidebar-header d-flex align-items-center">
        <img src="{{ asset('img/logo_e48-removebg-preview.png') }}" height="40" alt="VPA">
        <h5 class="text-white m-0 fw-bold">BỘ CHỈ HUY</h5>
    </div>

    <ul class="list-unstyled components">
        <li class="{{ request()->is('/') ? 'active' : '' }}">
            <a href="{{ route('dongchi.index') }}">
                <i class="bi bi-person-vcard-fill"></i>
                <span>Trích ngang Đội 9</span>
            </a>
        </li>
        <li>
            <a href="{{ route('thamkhach.index') }}">
                <i class="bi bi-person-walking"></i>
                <span>Thăm khách</span>
            </a>
        </li>
        @auth
            @if (Auth::user()->isAdmin())
                <li class="{{ request()->is('admin/accounts*') ? 'active' : '' }}">
                    <a href="{{ route('admin.accounts.index') }}">
                        <i class="bi bi-person-badge"></i>
                        <span>Quản lý tài khoản</span>
                    </a>
                </li>
            @endif
        @endauth
        <li>
            <a href="#">
                <i class="bi bi-calendar-check"></i>
                <span>Trực ban / Gác</span>
            </a>
        </li>
        <li>
            <a href="#">
                <i class="bi bi-gear-fill"></i>
                <span>Hệ thống</span>
            </a>
        </li>
    </ul>
</nav>
