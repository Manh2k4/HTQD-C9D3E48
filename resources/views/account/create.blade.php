@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="m-0">Thêm mới tài khoản cán bộ</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.accounts.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Cấp bậc</label>
                                    <select name="cap_bac" class="form-select">
                                        <option value="">-- Chọn cấp bậc --</option>
                                        <option value="Thiếu úy">Thiếu úy</option>
                                        <option value="Trung úy">Trung úy</option>
                                        <option value="Thượng úy">Thượng úy</option>
                                        <option value="Đại úy">Đại úy</option>
                                        <option value="Thiếu tá">Thiếu tá</option>
                                        <option value="Trung tá">Trung tá</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Chức vụ</label>
                                    <input type="text" name="chuc_vu" class="form-control" value="{{ old('chuc_vu') }}"
                                        placeholder="VD: Trợ lý, Chỉ huy trưởng...">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mật khẩu <span class="text-danger">*</span></label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Xác nhận mật khẩu <span class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation" class="form-control">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Vai trò hệ thống</label>
                                <select name="role_id" class="form-select">
                                    @foreach ($roles as $role)
                                        @if ($role->name === 'CanBo' || $role->id == 2)
                                            {{-- Chỉ hiện role CanBo --}}
                                            <option value="{{ $role->id }}" selected>
                                                Cán bộ nội bộ
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ghi chú</label>
                                <textarea name="ghi_chu" class="form-control" rows="2"></textarea>
                            </div>

                            <div class="text-end">
                                <a href="{{ route('admin.accounts.index') }}" class="btn btn-light">Hủy</a>
                                <button type="submit" class="btn btn-primary px-4">Lưu tài khoản</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
