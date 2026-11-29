<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsEmployee
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if (! $user) {
            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Vui lòng đăng nhập để tiếp tục.',
                ]);
        }

        if (! $user->isActive()) {
            abort(403, 'Tài khoản của bạn đang bị khóa hoặc tạm ngưng.');
        }

        if (! $user->isEmployee()) {
            abort(403, 'Bạn không có quyền truy cập khu vực nhân viên.');
        }

        return $next($request);
    }
}
