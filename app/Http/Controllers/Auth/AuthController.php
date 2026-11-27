<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = new User([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => isset($validated['phone']) ? trim((string) $validated['phone']) : null,
            'address' => isset($validated['address']) ? trim((string) $validated['address']) : null,
            'password' => Hash::make($validated['password']),
        ]);

        // BR-02: Khách tự đăng ký luôn nhận vai trò Người mua (buyer).
        $user->role = User::ROLE_BUYER;
        $user->status = User::STATUS_ACTIVE;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('catalog.home'))
            ->with('success', 'Đăng ký tài khoản thành công. Chào mừng bạn đến với FlowerShop!');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $email = strtolower(trim($validated['email']));
        $remember = (bool) ($validated['remember'] ?? false);

        if (! Auth::attempt(['email' => $email, 'password' => $validated['password']], $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Email hoặc mật khẩu không chính xác.',
                ]);
        }

        /** @var User $user */
        $user = Auth::user();
        if (! $user->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Tài khoản của bạn đang bị khóa hoặc tạm ngưng.',
                ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('catalog.home'))
            ->with('success', 'Đăng nhập thành công.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalog.home')
            ->with('success', 'Bạn đã đăng xuất an toàn.');
    }
}
