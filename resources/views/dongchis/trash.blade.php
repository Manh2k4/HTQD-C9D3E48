@extends('layouts.app')

@section('title', 'Thùng rác Hồ sơ - Đại đội 9')

@section('content')
    <div class="container-fluid p-0">
        <div class="table-container shadow-sm border-0 border-top border-danger border-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0 text-danger text-uppercase">
                    <i class="bi bi-trash3-fill me-2"></i>Danh sách hồ sơ đã tạm xóa
                </h5>
                <a href="{{ route('dongchi.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Quay lại danh sách chính
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light">
                        <tr class="small text-uppercase fw-bold text-muted">
                            <th class="text-center py-3">STT</th>
                            <th>Hồ sơ quân nhân</th>
                            <th class="text-center">Đơn vị</th>
                            <th class="text-center">Ngày xóa</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ds_trash as $item)
                            <tr>
                                <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item->anh_dai_dien_url }}" class="avatar-sm me-3 border shadow-sm"
                                            style="width: 40px; height: 50px; object-fit: cover;">
                                        <div>
                                            <div class="fw-bold text-dark">{{ $item->ho_ten }}</div>
                                            <small class="text-muted">{{ $item->cap_bac }} - {{ $item->chuc_vu }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center fw-bold text-success">{{ strtoupper($item->don_vi) }}</td>
                                <td class="text-center small text-muted">
                                    {{ $item->deleted_at->format('H:i d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    <div class="btn-group shadow-sm">
                                        <!-- Nút Khôi phục -->
                                        <form action="{{ route('dongchi.restore', $item->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-white btn-sm border text-primary"
                                                title="Khôi phục hồ sơ">
                                                <i class="bi bi-arrow-counterclockwise"></i> Khôi phục
                                            </button>
                                        </form>

                                        <!-- Nút Xóa vĩnh viễn -->
                                        <form action="{{ route('dongchi.forceDelete', $item->id) }}" method="POST"
                                            onsubmit="return confirm('CẢNH BÁO: Hồ sơ này sẽ bị xóa vĩnh viễn và không thể khôi phục. Đồng chí chắc chắn chứ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-white btn-sm border text-danger"
                                                title="Xóa vĩnh viễn">
                                                <i class="bi bi-x-circle-fill"></i> Xóa vĩnh viễn
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-trash2 fs-1 d-block mb-2 opacity-25"></i>
                                    Thùng rác hiện đang trống.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $ds_trash->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection
