<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User; // Import model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;


class UserController extends Controller
{
    /**
     * Hiển thị danh sách tài khoản người dùng.
     *
     * @param  \Illuminate\Http\Request  $request

     */
    public function index(Request $request)
    {
        $query = User::query();
        $users = $query->with('role') // Đảm bảo dòng này có
            ->latest()
            ->paginate(10);


        // Lọc theo tìm kiếm (tên hoặc email)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%');
        }

        // Lọc theo tháng đăng ký
        if ($request->filled('month')) {
            $month = $request->input('month'); // Định dạng YYYY-MM
            $query->whereYear('created_at', substr($month, 0, 4))
                ->whereMonth('created_at', substr($month, 5, 2));
        }

        // Sắp xếp và phân trang
        $users = $query->with('role') // Tải quan hệ role để hiển thị tên vai trò
            ->latest() // Sắp xếp theo ngày tạo mới nhất
            ->paginate(10); // Phân trang 10 người dùng mỗi trang

        return view('account.users_list', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('account.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            'cap_bac' => 'nullable|string',
            'chuc_vu' => 'nullable|string',
        ], [
            'email.unique' => 'Email này đã được sử dụng.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'cap_bac' => $request->cap_bac,
            'chuc_vu' => $request->chuc_vu,
            'role_id' => $request->role_id,
            'ghi_chu' => $request->ghi_chu,
        ]);

        return redirect()->route('admin.accounts.index')->with('success', 'Thêm tài khoản cán bộ thành công!');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('account.edit', compact('user', 'roles'));
    }

    /**
     * Xử lý cập nhật thông tin
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // unique:users,email,$user->id giúp bỏ qua kiểm tra trùng email với chính nó
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed', // nullable: cho phép để trống
            'role_id' => 'required|exists:roles,id',
            'cap_bac' => 'nullable|string',
            'chuc_vu' => 'nullable|string',
        ], [
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'cap_bac' => $request->cap_bac,
            'chuc_vu' => $request->chuc_vu,
            'role_id' => $request->role_id,
            'ghi_chu' => $request->ghi_chu,
        ];

        // Nếu người dùng nhập mật khẩu mới thì mới cập nhật password
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        Alert::success('Cập nhật thông tin thành công')
            ->autoClose(3000)
            ->hideCloseButton();
        return redirect()->route('admin.accounts.index');
    }

    public function toggleStatus(User $user)
    {
        $user->is_active = !$user->is_active;
        $user->save();
        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công.');
    }
}
