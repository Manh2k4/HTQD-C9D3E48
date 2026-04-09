<?php

namespace App\Http\Controllers;

use App\Models\ThamKhach;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Mail\ParentInfoMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;

class ThamKhachController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Hiển thị danh sách (Dành cho cán bộ)
    public function index(Request $request)
    {
        $query = ThamKhach::query();

        // 1. Lọc theo từ khóa (Keyword)
        if ($request->filled('keyword')) {
            $query->search($request->keyword); // Giả sử bạn đã có scopeSearch trong Model
        }

        // 2. Lọc theo ngày cụ thể (Nếu người dùng chọn ô date)
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // 3. Lọc theo mốc thời gian (Chỉ chạy nếu không chọn ngày cụ thể để tránh xung đột)
        elseif ($request->filled('period')) {
            switch ($request->period) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', Carbon::now()->month)
                        ->whereYear('created_at', Carbon::now()->year);
                    break;
                case 'year':
                    $query->whereYear('created_at', Carbon::now()->year);
                    break;
            }
        }

        $ds_tham_khach = $query->latest()->paginate(15)->withQueryString();

        return view('thamkhachs.index', compact('ds_tham_khach'));
    }

    // Hiển thị Form đăng ký (Dành cho người thân)
    public function create()
    {
        return view('thamkhachs.create');
    }

    // Xử lý lưu dữ liệu
    /**
     * Xử lý lưu dữ liệu và gửi thông báo SMS tự động
     */
    public function store(Request $request)
    {
        // 1. Định nghĩa danh sách ngày nghỉ
        $le_duong_lich = ['01-01', '30-04', '01-05', '02-09'];
        $tet_am_lich = [
            '2027-02-05',
            '2027-02-06',
            '2027-02-07',
            '2027-02-08',
            '2027-02-09',
            '2027-02-10',
        ];

        // 2. Validate dữ liệu cực kỳ chặt chẽ
        $validated = $request->validate([
            'ten_dong_chi'      => 'required|string|max:255',
            'nam_sinh_dong_chi' => 'required|digits:4|integer|min:1950|max:' . date('Y'),
            'ho_ten_khach'      => 'required|string|max:255',
            'quan_he_khach'     => 'required|string|max:100',
            'so_luong_nguoi'    => 'required|integer|min:1',
            'sdt_khach'         => 'required|numeric|digits_between:10,11',
            'cccd_khach'        => 'nullable|numeric|digits:12',
            'ngay_den_tham'     => [
                'required',
                'date',
                'after_or_equal:today',
                function ($attribute, $value, $fail) use ($le_duong_lich, $tet_am_lich) {
                    $date = Carbon::parse($value);
                    if (!$date->isSunday() && !in_array($date->format('d-m'), $le_duong_lich) && !in_array($date->format('Y-m-d'), $tet_am_lich)) {
                        return $fail('Đơn vị chỉ tiếp khách vào Chủ Nhật hoặc các ngày nghỉ Lễ, Tết theo quy định.');
                    }
                }
            ],
            'gio_den_tham'      => [
                'required',
                function ($attribute, $value, $fail) {
                    $time = Carbon::createFromFormat('H:i', $value);
                    if (!$time->between(Carbon::createFromFormat('H:i', '09:00'), Carbon::createFromFormat('H:i', '15:00'))) {
                        return $fail('Giờ thăm khách quy định từ 09h00 sáng đến 15h00 chiều.');
                    }
                }
            ],
            'ghi_chu'           => 'nullable|string|max:500',
        ], [
            'required'              => 'Trường này bắt buộc phải nhập.',
            'sdt_khach.digits_between' => 'Số điện thoại phải có 10 hoặc 11 số.',
            'ngay_den_tham.after_or_equal' => 'Ngày thăm không được là ngày trong quá khứ.',
        ]);

        try {
            // --- BƯỚC 1: LƯU DỮ LIỆU VÀO DATABASE ---
            $thamKhach = ThamKhach::create($validated);

            // --- BƯỚC 2: CHUẨN BỊ DỮ LIỆU GỬI MAIL ---
            // Lấy đúng các biến đã được validate
            $mailData = [
                'parent_name'  => $validated['ho_ten_khach'],
                'phone'        => $validated['sdt_khach'],
                'relationship' => $validated['quan_he_khach'],
                'guest_count'  => $validated['so_luong_nguoi'],
                'soldier_name' => $validated['ten_dong_chi'],
                'visit_time'   => Carbon::parse($validated['ngay_den_tham'])->format('d/m/Y') . ' lúc ' . $validated['gio_den_tham'],
                'notes'        => $validated['ghi_chu'] ?? 'Không có',
            ];

            // --- BƯỚC 3: GỬI GMAIL (Bọc trong try-catch để nếu mail lỗi web vẫn chạy) ---
            try {
                Mail::to('tongtam867@gmail.com')->send(new ParentInfoMail($mailData));
            } catch (\Exception $mailEx) {
                // Chỉ ghi lỗi vào log hệ thống, không làm gián đoạn người dùng
                Log::error("Lỗi gửi Gmail: " . $mailEx->getMessage());
            }

            // --- BƯỚC 4: THÔNG BÁO THÀNH CÔNG ---
            Alert::success('Đăng ký thành công', 'Thông tin đã được gửi tới hệ thống trực ban. Chúc bác thượng lộ bình an!')
                ->autoClose(5000);

            return redirect()->back();
        } catch (\Exception $e) {
            Log::error("Lỗi nghiêm trọng tại ThamKhachController: " . $e->getMessage());
            Alert::error('Đã có lỗi xảy ra', 'Không thể lưu thông tin. Vui lòng liên hệ trực ban.')->persistent();
            return redirect()->back()->withInput();
        }
    }

    /**
     * Hàm hỗ trợ chuyển tiếng Việt có dấu thành không dấu (để gửi SMS rẻ và chuẩn)
     */
    private function remove_accents($str)
    {
        $str = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $str);
        $str = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $str);
        $str = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $str);
        $str = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $str);
        $str = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ở|ữ)/", 'u', $str);
        $str = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $str);
        $str = preg_replace("/(đ)/", 'd', $str);
        $str = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $str);
        $str = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $str);
        $str = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $str);
        $str = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $str);
        $str = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $str);
        $str = preg_replace("/(Ỳ|Ý|ỵ|Ỷ|Ỹ)/", 'Y', $str);
        $str = preg_replace("/(Đ)/", 'D', $str);
        return $str;
    }

    /**
     * Display the specified resource.
     */
    public function show(ThamKhach $thamKhach)
    {
        return response()->json($thamKhach);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ThamKhach $thamKhach)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ThamKhach $thamKhach)
    {
        //
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $thamKhach = ThamKhach::findOrFail($id);

            // Đảo trạng thái
            $thamKhach->status = ($thamKhach->status == 'cho_duyet') ? 'da_duyet' : 'cho_duyet';
            $thamKhach->save();

            return response()->json([
                'success' => true,
                'new_status' => $thamKhach->status,
                'message' => 'Cập nhật trạng thái thành công!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy dữ liệu hoặc có lỗi xảy ra.'
            ], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ThamKhach $thamKhach)
    {
        //
    }
}
