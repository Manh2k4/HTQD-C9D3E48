<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;    // Import LoginRequest
use App\Http\Requests\RegisterRequest; // Import RegisterRequest
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException; // Đã import
use RealRashid\SweetAlert\Facades\Alert;

class AuthController extends Controller
{
    /**
     * Bảo vệ các route chỉ dành cho khách (guest).
     */

    /**
     * Hiển thị form đăng nhập.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Xử lý yêu cầu đăng nhập.
     */
    public function login(Request $request)
    {
        // 1. Validate dữ liệu đầu vào
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        // 2. Tìm người dùng theo email trước để kiểm tra trạng thái khóa/mở
        $user = \App\Models\User::where('email', $request->email)->first();

        // 3. Kiểm tra nếu tìm thấy user nhưng tài khoản đang bị khóa (is_active = 0)
        if ($user && $user->is_active == 0) {
            // Sử dụng session flash để gửi thông báo cho thư viện Alert (SweetAlert, Toastr, v.v.)
            Alert::error('Tài khoản của bạn đã bị chỉ huy khóa.')
                ->autoClose(5000)
                ->hideCloseButton();
            return back()
                ->withInput($request->only('email'));
        }

        // 4. Thực hiện đăng nhập (Chỉ dùng email và password)
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Kiểm tra quyền chuyển hướng
            if ($user->role_id === 1) {
                Alert::success('Chào mừng Chỉ huy quay trở lại!')
                    ->autoClose(3000)
                    ->hideCloseButton();
                return redirect()->intended('/dong-chis');
            }
            Alert::success('Đăng nhập thành công!')
                ->autoClose(3000)
                ->hideCloseButton();
            return redirect()->intended('/dong-chis');
        }

        // 5. Nếu sai mật khẩu hoặc email không tồn tại trong hệ thống
        throw ValidationException::withMessages([
            'email' => ['Thông tin đăng nhập không chính xác.'],
        ]);
    }

    /**
     * Hiển thị form đăng ký.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Xử lý yêu cầu đăng ký.
     */
    // public function register(RegisterRequest $request)
    // {
    //     $validatedData = $request->validated();

    //     // Tạo người dùng mới
    //     $user = User::create([
    //         'name' => $validatedData['name'],
    //         'email' => $validatedData['email'],
    //         'password' => Hash::make($validatedData['password']), // Hash mật khẩu
    //         'role_id' => 3, // Gán role_id = 3 (Customer) mặc định cho tài khoản mới (Cần đảm bảo role 3 tồn tại trong bảng roles)
    //         'is_active' => true, // Kích hoạt tài khoản ngay lập tức
    //         // Các trường khác như address, avatar, phone sẽ được điền sau qua profile
    //         // nếu bạn muốn thêm vào form đăng ký, cần bổ sung vào RegisterRequest và $fillable của User Model
    //     ]);

    //     // Tự động đăng nhập cho người dùng sau khi đăng ký thành công
    //     Auth::login($user);

    //     // Chuyển hướng về trang chủ
    //     return redirect('/')->with('success', 'Đăng ký tài khoản thành công!');
    // }

    /**
     * Đăng xuất người dùng.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/'); // Chuyển hướng về trang chủ sau khi logout
    }
}
