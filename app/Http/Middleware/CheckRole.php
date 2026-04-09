<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Kiểm tra role_id có nằm trong danh sách truyền vào không
        if (in_array($user->role_id, $roles)) {
            return $next($request);
        }
        if (!in_array($user->role_id, $roles)) {
            abort(403, 'Bạn không có quyền truy cập chức năng này.');
        }
    }
}
