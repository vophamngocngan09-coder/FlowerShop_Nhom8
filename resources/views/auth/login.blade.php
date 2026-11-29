@extends('catalog.layout')

@section('title', 'Đăng nhập | FlowerShop')

@section('content')
<div class="container page-shell">
    <div class="auth-wrap">
        <div class="page-header text-center">
            <span class="kicker">CHÀO MỪNG TRỞ LẠI</span>
            <h1>Đăng nhập</h1>
            <p>Đăng nhập tài khoản FlowerShop để tiếp tục đặt hàng và quản lý đơn.</p>
        </div>

        <div class="surface-card">
            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf

                <div class="field-group">
                    <label class="field-label" for="email">Email <span class="field-required">*</span></label>
                    <input class="field-control" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="email@example.com">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="password">Mật khẩu <span class="field-required">*</span></label>
                    <input class="field-control" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Nhập mật khẩu">
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group d-flex align-items-center justify-content-between">
                    <label class="d-inline-flex align-items-center gap-2" style="font-size: 12px; cursor: pointer;">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ghi nhớ đăng nhập</span>
                    </label>
                </div>

                <button class="button button-dark w-100" type="submit">Đăng nhập</button>
            </form>

            <p class="mt-3 mb-0 text-center" style="font-size: 12px; color: var(--muted);">
                Chưa có tài khoản?
                <a href="{{ route('register') }}" style="color: var(--rose); font-weight: 600; text-decoration: underline;">Đăng ký tài khoản mới</a>
            </p>
        </div>
    </div>
</div>
@endsection
