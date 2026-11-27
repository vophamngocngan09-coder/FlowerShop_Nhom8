@extends('catalog.layout')

@section('title', 'Đăng ký tài khoản | FlowerShop')

@section('content')
<div class="container page-shell">
    <div class="auth-wrap">
        <div class="page-header text-center">
            <span class="kicker">TÀI KHOẢN NGƯỜI MUA</span>
            <h1>Đăng ký thành viên</h1>
            <p>Tạo tài khoản để đặt hoa nhanh chóng và theo dõi trạng thái đơn hàng.</p>
        </div>

        <div class="surface-card">
            <form method="POST" action="{{ route('register.store') }}" novalidate>
                @csrf

                <div class="field-group">
                    <label class="field-label" for="name">Họ và tên <span class="field-required">*</span></label>
                    <input class="field-control" id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" placeholder="Ví dụ: Nguyễn Minh Anh">
                    @error('name')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="email">Email <span class="field-required">*</span></label>
                    <input class="field-control" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="email@example.com">
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="phone">Số điện thoại</label>
                    <input class="field-control" id="phone" name="phone" type="text" value="{{ old('phone') }}" autocomplete="tel" placeholder="0901234567">
                    @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="address">Địa chỉ mặc định</label>
                    <input class="field-control" id="address" name="address" type="text" value="{{ old('address') }}" autocomplete="street-address" placeholder="Số nhà, tên đường, quận/huyện, tỉnh/thành">
                    @error('address')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="password">Mật khẩu <span class="field-required">*</span></label>
                    <input class="field-control" id="password" name="password" type="password" required autocomplete="new-password" placeholder="Tối thiểu 8 ký tự">
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="password_confirmation">Xác nhận mật khẩu <span class="field-required">*</span></label>
                    <input class="field-control" id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Nhập lại mật khẩu">
                </div>

                <button class="button button-dark w-100" type="submit">Tạo tài khoản</button>
            </form>

            <p class="mt-3 mb-0 text-center" style="font-size: 12px; color: var(--muted);">
                Đã có tài khoản?
                <a href="{{ route('login') }}" style="color: var(--rose); font-weight: 600; text-decoration: underline;">Đăng nhập ngay</a>
            </p>
        </div>
    </div>
</div>
@endsection
