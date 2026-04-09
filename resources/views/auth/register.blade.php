@extends('layouts.auth')
@section('title', 'Đăng ký tài khoản thân nhân')

@section('content')
    <div class="auth-card register-mode">
        <div class="auth-form-container">
            <div class="form-header">
                <h2>ĐĂNG KÝ THÂN NHÂN</h2>
                <p>Vui lòng cung cấp thông tin chính xác</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="mil-form">
                @csrf
                <div class="form-group">
                    <label>Họ và tên thân nhân</label>
                    <input type="text" name="name" placeholder="Ví dụ: Nguyễn Văn A" value="{{ old('name') }}">
                </div>

                <div class="form-group">
                    <label>Địa chỉ Email</label>
                    <input type="email" name="email" placeholder="email@gmail.com">
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Mật khẩu</label>
                        <input type="password" name="password" id="p1">
                    </div>
                    <div class="form-group">
                        <label>Xác nhận mật khẩu</label>
                        <input type="password" name="password_confirmation" id="p2">
                    </div>
                </div>

                <div class="reg-terms">
                    Bằng cách đăng ký, tôi cam kết các thông tin khai báo là đúng sự thật và chấp hành các nội quy của đơn
                    vị.
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-mil-primary">TẠO TÀI KHOẢN</button>
                    <a href="{{ route('login') }}" class="btn-mil-outline">QUAY LẠI</a>
                </div>
            </form>
        </div>

        <div class="auth-side-image">
            <div class="overlay"></div>
            <div class="side-content">
                <i class="fas fa-shield-halved" style="font-size: 4rem; color: #ffd700;"></i>
                <h3>Hệ Thống An Toàn</h3>
                <p>Thông tin cá nhân được bảo mật theo tiêu chuẩn.</p>
            </div>
        </div>
    </div>
@endsection
@include('auth.lib')
