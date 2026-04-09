<?php

namespace App\Http\Controllers;

use App\Models\DongChi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Exports\DongChiExport;
use App\Imports\DongChiImport;
use Maatwebsite\Excel\Facades\Excel;

class DongChiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = DongChi::query();

        // 1. Lọc theo từ khóa (Tên, quê quán) - Sử dụng scopeSearch đã viết ở Model
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // 1. Tính toán số lượng trong thùng rác (Tính toàn cục, không theo bộ lọc)
        $trashCount = DongChi::onlyTrashed()->count();


        // 2. Lọc theo Tiểu đội (a1 -> a12)
        $query->when($request->filled('tieu_doi'), function ($q) use ($request) {
            return $q->where('don_vi', 'LIKE', '%' . $request->tieu_doi . '%');
        });

        // 3. Lọc theo Trung đội (b1 -> b3)
        $query->when($request->filled('trung_doi'), function ($q) use ($request) {
            return $q->where('don_vi', 'LIKE', '%' . $request->trung_doi . '%');
        });

        // 4. Lọc theo Chức vụ (at, bt, ct, ctv...)
        $query->when($request->filled('chuc_vu'), function ($q) use ($request) {
            return $q->where('chuc_vu', 'LIKE', '%' . $request->chuc_vu . '%');
        });

        // 5. Lọc theo Chính trị (Đảng, Đoàn)
        $query->when($request->filled('chinh_tri'), function ($q) use ($request) {
            return $q->where('loai_chinh_tri', $request->chinh_tri);
        });

        // 6. THỐNG KÊ TOÀN BỘ (Sau khi đã áp dụng các bộ lọc trên)
        $stats = [
            'total' => $query->count(),
            'dang_vien' => (clone $query)->where('loai_chinh_tri', 'Đảng')->count(),
            'doan_vien' => (clone $query)->where('loai_chinh_tri', 'Đoàn')->count(),
            'ten_don_vi' => $request->tieu_doi ? strtoupper($request->tieu_doi) : ($request->trung_doi ? strtoupper($request->trung_doi) : 'Đại đội 9')
        ];

        // 7. SẮP XẾP THEO ID (Tăng dần từ 1 đến hết) VÀ PHÂN TRANG
        $ds_dong_chi = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();

        return view('dongchis.list', compact('ds_dong_chi', 'stats', 'trashCount'));
    }

    /**
     * Lấy thông tin chi tiết qua AJAX để hiển thị Modal
     */
    public function show(DongChi $dong_chi) // Đổi từ $dongchi -> $dong_chi
    {
        // Sử dụng 'dongchi' làm key truyền sang view để không phải sửa file Blade cũ
        return view('dongchis.show_detail', ['dongchi' => $dong_chi]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dongchis.create');
    }

    public function store(Request $request)
    {
        // 1. Định nghĩa luật Validate (Tiếng Việt)
        $rules = [
            'ho_ten' => 'required|max:255',
            'ngay_sinh' => 'required|date',
            'anh_dai_dien' => 'nullable|image|mimes:jpeg,png,jpg|max:10048',
            'dan_toc' => 'required',
            'ton_giao' => 'required',
            'cap_bac' => 'required',
            'chuc_vu' => 'required',
            'don_vi' => 'required',
            'hoc_van' => 'required',
            'loai_chinh_tri' => 'required|in:Đảng,Đoàn',
            'ngay_vao_dang_doan' => 'nullable|date',
            'que_quan' => 'required',
            'noi_dk_hktt' => 'required',
            'ho_ten_bo' => 'required',
            'nam_sinh_bo' => 'required|numeric|digits:4',
            'ho_ten_me' => 'required',
            'nam_sinh_me' => 'required|numeric|digits:4',
            'sdt_gia_dinh' => 'nullable|numeric|digits_between:10,11',
        ];

        // 2. Định nghĩa thông báo lỗi Tiếng Việt
        $messages = [
            'required' => 'Trường :attribute không được để trống.',
            'date' => 'Trường :attribute không đúng định dạng ngày tháng.',
            'image' => 'File tải lên phải là hình ảnh.',
            'mimes' => 'Ảnh phải có định dạng: jpeg, png, jpg.',
            'max' => 'Dung lượng ảnh không quá 10MB.',
            'numeric' => ':attribute phải là số.',
            'digits' => ':attribute phải bao gồm :digits chữ số.',
            'digits_between' => ':attribute phải từ 10 đến 11 số.',
            'in' => ':attribute không hợp lệ.',
        ];

        // 3. Tùy chỉnh tên trường hiển thị lỗi
        $attributes = [
            'ho_ten' => 'Họ và tên',
            'ngay_sinh' => 'Ngày sinh',
            'dan_toc' => 'Dân tộc',
            'ton_giao' => 'Tôn giáo',
            'cap_bac' => 'Cấp bậc',
            'chuc_vu' => 'Chức vụ',
            'don_vi' => 'Đơn vị',
            'hoc_van' => 'Học vấn',
            'loai_chinh_tri' => 'Loại chính trị',
            'que_quan' => 'Quê quán',
            'noi_dk_hktt' => 'Nơi ĐKHKTT',
            'ho_ten_bo' => 'Họ tên bố',
            'nam_sinh_bo' => 'Năm sinh bố',
            'ho_ten_me' => 'Họ tên mẹ',
            'nam_sinh_me' => 'Năm sinh mẹ',
            'sdt_gia_dinh' => 'Số điện thoại',
        ];

        $request->validate($rules, $messages, $attributes);

        // 4. Xử lý lưu dữ liệu
        $data = $request->all();

        // Xử lý upload ảnh nếu có
        if ($request->hasFile('anh_dai_dien')) {
            $path = $request->file('anh_dai_dien')->store('anh_dong_chi', 'public');
            $data['anh_dai_dien'] = $path;
        }

        DongChi::create($data);

        return redirect()->route('dongchi.index')->with('success', 'Thêm mới quân nhân thành công!');
    }


    /* Show the form for editing the specified resource.
     */
    public function edit(DongChi $dong_chi) // Đổi từ $dongchi -> $dong_chi
    {
        return view('dongchis.edit', ['dongchi' => $dong_chi]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DongChi $dong_chi)
    {
        // 1. Tái sử dụng quy tắc Validate (Có thể tách ra FormRequest nếu muốn Senior hơn)
        $request->validate([
            'ho_ten' => 'required|max:255',
            'ngay_sinh' => 'required|date',
            'anh_dai_dien' => 'nullable|image|mimes:jpeg,png,jpg|max:10048',
            'dan_toc' => 'required',
            'ton_giao' => 'required',
            'cap_bac' => 'required',
            'chuc_vu' => 'required',
            'don_vi' => 'required',
            'hoc_van' => 'required',
            'loai_chinh_tri' => 'required|in:Đảng,Đoàn',
            'que_quan' => 'required',
            'noi_dk_hktt' => 'required',
            'ho_ten_bo' => 'required',
            'nam_sinh_bo' => 'required|numeric|digits:4',
            'ho_ten_me' => 'required',
            'nam_sinh_me' => 'required|numeric|digits:4',
        ], [
            'required' => 'Trường :attribute bắt buộc phải nhập.',
            'digits' => ':attribute phải đúng :digits chữ số.'
        ]);

        $data = $request->all();

        // 2. Xử lý ảnh đại diện
        if ($request->hasFile('anh_dai_dien')) {
            // Xóa ảnh cũ nếu tồn tại để tránh rác server
            if ($dong_chi->anh_dai_dien && Storage::disk('public')->exists($dong_chi->anh_dai_dien)) {
                Storage::disk('public')->delete($dong_chi->anh_dai_dien);
            }
            // Lưu ảnh mới
            $path = $request->file('anh_dai_dien')->store('anh_dong_chi', 'public');
            $data['anh_dai_dien'] = $path;
        }

        // 3. Cập nhật dữ liệu
        $dong_chi->update($data);

        return redirect()->route('dongchi.index')->with('success', 'Cập nhật thông tin đồng chí ' . $dong_chi->ho_ten . ' thành công!');
    }

    // Hàm xóa mềm (Chuyển vào thùng rác)

    public function destroy(DongChi $dong_chi) // Đổi thành $dong_chi để khớp với Route Binding
    {
        // Ghi Log bắt đầu tiến trình
        Log::info('--- Bắt đầu tiến trình xóa mềm ---');
        Log::info('Dữ liệu nhận được:', [
            'id' => $dong_chi->id,
            'ho_ten' => $dong_chi->ho_ten,
            'exists' => $dong_chi->exists // Nếu cái này false là do Model Binding sai
        ]);

        if (!$dong_chi->exists) {
            Log::error('Lỗi: Không tìm thấy quân nhân. Model rỗng do sai tham số Route.');
            return redirect()->back()->with('error', 'Lỗi hệ thống: Không thể xác định quân nhân cần xóa.');
        }

        try {
            // Thực hiện xóa mềm
            $dong_chi->delete();

            Log::info('Xóa mềm thành công ID: ' . $dong_chi->id);

            return redirect()->route('dongchi.index')
                ->with('success', 'Đã chuyển hồ sơ đồng chí ' . $dong_chi->ho_ten . ' vào thùng rác.');
        } catch (\Exception $e) {
            Log::error('Lỗi phát sinh khi xóa: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Lỗi server khi thực hiện xóa.');
        }
    }

    // Danh sách quân nhân trong thùng rác
    public function trash()
    {
        $ds_trash = DongChi::onlyTrashed()->orderBy('deleted_at', 'desc')->paginate(10);
        return view('dongchis.trash', compact('ds_trash'));
    }

    // Khôi phục quân nhân
    public function restore($id)
    {
        $dongchi = DongChi::withTrashed()->findOrFail($id);
        $dongchi->restore();
        return redirect()->route('dongchi.trash')->with('success', 'Đã khôi phục hồ sơ quân nhân.');
    }

    // Xóa vĩnh viễn (Force Delete)
    public function forceDelete($id)
    {
        $dongchi = DongChi::withTrashed()->findOrFail($id);

        // Xóa file ảnh chân dung trong storage cho sạch server
        if ($dongchi->anh_dai_dien && Storage::disk('public')->exists($dongchi->anh_dai_dien)) {
            Storage::disk('public')->delete($dongchi->anh_dai_dien);
        }

        $dongchi->forceDelete();
        return redirect()->route('dongchi.trash')->with('success', 'Đã xóa vĩnh viễn hồ sơ khỏi hệ thống.');
    }

    public function export(Request $request)
    {
        $query = DongChi::query();

        // Tái sử dụng logic lọc giống hệt trang Index
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('trung_doi')) {
            $query->where('don_vi', 'LIKE', '%' . $request->trung_doi . '%');
        }
        if ($request->filled('tieu_doi')) {
            $query->where('don_vi', 'LIKE', '%' . $request->tieu_doi . '%');
        }
        if ($request->filled('chinh_tri')) {
            $query->where('loai_chinh_tri', $request->chinh_tri);
        }

        $fileName = 'Trich_Ngang_Quan_Nhan_' . now()->format('d_m_Y_H_i') . '.xlsx';

        return Excel::download(new DongChiExport($query), $fileName);
    }


    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Log::info('--- Bắt đầu Import Excel ---');
            Excel::import(new DongChiImport, $request->file('file_excel'));

            return redirect()->back()->with('success', 'Nạp dữ liệu thành công!');
        } catch (\Exception $e) {
            // Ghi lỗi chi tiết vào log
            Log::error('Lỗi Import Excel: ' . $e->getMessage());
            Log::error($e->getTraceAsString());

            return redirect()->back()->with('error', 'Lỗi dữ liệu: ' . $e->getMessage());
        }
    }
}
