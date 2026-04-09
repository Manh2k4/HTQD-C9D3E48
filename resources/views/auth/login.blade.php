@extends('layouts.auth')
@section('title', 'Đăng nhập hệ thống')

@section('content')
    <div class="auth-card">
        <!-- Cột Ảnh (Chỉ hiện trên Desktop) -->
        <div class="auth-side-image">
            <div class="overlay"></div>
            <div class="side-content">
                <img src="{{ asset('img/logo_e48-removebg-preview.png') }}" alt="Logo" class="mil-logo">
                <h1>VÌ NHÂN DÂN QUÊN MÌNH</h1>
                <p>Hệ thống đăng ký thăm thân trực tuyến</p>
            </div>
        </div>

        <!-- Cột Form -->
        <div class="auth-form-container">
            <div class="form-header">
                <h2>ĐĂNG NHẬP</h2>
                <p>Dành cho sĩ quan</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="mil-form">
                @csrf
                <div class="form-group">
                    <label><i class="fas fa-user-shield"></i> Tài khoản (Email)</label>
                    <input type="email" name="email" placeholder="nhap@email.com" value="{{ old('email') }}"
                        class="@error('email') is-invalid @enderror">
                    @error('email')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label><i class="fas fa-key"></i> Mật khẩu</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" id="password-field" placeholder="********">
                        <button type="button" class="toggle-pass"><i class="fas fa-eye"></i></button>
                    </div>
                    @error('password')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Ghi nhớ
                    </label>
                    <a href="#" class="forgot-link">Quên mật khẩu?</a>
                </div>

                <button type="submit" class="btn-mil-primary">XÁC NHẬN ĐĂNG NHẬP</button>


            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.querySelector('.toggle-pass').addEventListener('click', function() {
            const input = document.getElementById('password-field');
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    </script>
@endpush
@include('auth.lib')
