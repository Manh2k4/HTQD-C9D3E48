@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="m-0 font-weight-bold text-primary">Danh sách tài khoản cán bộ</h5>
                <a href="{{ route('admin.accounts.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> Thêm tài khoản mới
                </a>
            </div>
            <div class="card-body">
                <!-- Bộ lọc -->
                <form method="GET" class="row g-3 mb-4">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Tìm tên hoặc email..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="month" name="month" class="form-control" value="{{ request('month') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-secondary w-100">Lọc</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Họ và tên</th>
                                <th>Cấp bậc / Chức vụ</th>
                                <th>Email</th>
                                <th>Quyền</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>
                                        <strong>{{ $user->name }}</strong><br>
                                        <small class="text-muted">ID: #{{ $user->id }}</small>
                                    </td>
                                    <td>{{ $user->cap_bac }} <br> <small>{{ $user->chuc_vu }}</small></td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="badge bg-info">{{ $user->role->name ?? 'N/A' }}</span></td>
                                    <td>
                                        @if ($user->is_active)
                                            <span class="badge bg-success">Hoạt động</span>
                                        @else
                                            <span class="badge bg-danger">Đang khóa</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.accounts.toggleStatus', $user) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <a href="{{ route('admin.accounts.edit', $user->id) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="submit"
                                                class="btn btn-sm {{ $user->is_active ? 'btn-warning' : 'btn-success' }}">
                                                {{ $user->is_active ? 'Khóa' : 'Mở khóa' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
