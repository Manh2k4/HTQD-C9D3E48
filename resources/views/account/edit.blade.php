@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-warning text-dark fw-bold">
                        <h5 class="m-0"><i class="bi bi-pencil-square"></i> Chỉnh sửa tài khoản cán bộ</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.accounts.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                                    <input type="text" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $user->name) }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email', $user->email) }}">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Cấp bậc</label>
                                    <select name="cap_bac" class="form-select">
                                        <option value="">-- Chọn cấp bậc --</option>
                                        @foreach (['Thiếu úy', 'Trung úy', 'Thượng úy', 'Đại úy', 'Thiếu tá', 'Trung tá', 'Thượng tá', 'Đại tá'] as $rank)
                                            <option value="{{ $rank }}"
                                                {{ old('cap_bac', $user->cap_bac) == $rank ? 'selected' : '' }}>
                                                {{ $rank }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Chức vụ</label>
                                    <input type="text" name="chuc_vu" class="form-control"
                                        value="{{ old('chuc_vu', $user->chuc_vu) }}"
                                        placeholder="VD: Trợ lý, Chỉ huy trưởng...">
                                </div>
                            </div>

                            <div class="row border rounded p-3 bg-light mb-3">
                                <div class="col-12">
                                    <p class="text-muted mb-2"><i class="bi bi-info-circle"></i> Để trống mật khẩu nếu không
                                        muốn thay đổi</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Mật khẩu mới</label>
                                    <input type="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="Nhập nếu muốn đổi">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Xác nhận mật khẩu mới</label>
                                    <input type="password" name="password_confirmation" class="form-control"
                                        placeholder="Nhập lại mật khẩu">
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
                                <label class="form-label fw-bold">Ghi chú</label>
                                <textarea name="ghi_chu" class="form-control" rows="2">{{ old('ghi_chu', $user->ghi_chu) }}</textarea>
                            </div>

                            <div class="text-end border-top pt-3">
                                <a href="{{ route('admin.accounts.index') }}" class="btn btn-light border">Hủy</a>
                                <button type="submit" class="btn btn-warning px-4 fw-bold text-dark">Cập nhật tài
                                    khoản</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
