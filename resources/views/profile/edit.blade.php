@extends('catalog.layout')

@section('title', 'Hồ sơ cá nhân | FlowerShop')

@section('content')
<div class="container page-shell">
    <div class="breadcrumb">
        <a href="{{ route('catalog.home') }}">Trang chủ</a>
        <span>/</span>
        <span>Hồ sơ cá nhân</span>
    </div>

    <div class="page-header">
        <span class="kicker">TÀI KHOẢN CỦA TÔI</span>
        <h1>Hồ sơ cá nhân</h1>
        <p>Quản lý thông tin liên hệ và bảo mật tài khoản của bạn.</p>
    </div>

    <div class="profile-grid">
        <section class="surface-card">
            <h2 class="surface-title">Thông tin cá nhân</h2>
            <form method="POST" action="{{ route('profile.update') }}" novalidate>
                @csrf
                @method('PUT')

                <div class="field-group">
                    <label class="field-label" for="name">Họ và tên <span class="field-required">*</span></label>
                    <input class="field-control" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
                    @error('name')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="email">Email <span class="field-required">*</span></label>
                    <input class="field-control" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                    @error('email')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="phone">Số điện thoại</label>
                    <input class="field-control" id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" placeholder="0901234567">
                    @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="address">Địa chỉ nhận hàng mặc định</label>
                    <input class="field-control" id="address" name="address" type="text" value="{{ old('address', $user->address) }}" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành">
                    @error('address')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Vai trò tài khoản</label>
                    <input class="field-control" type="text" value="{{ $user->roleLabel() }}" disabled>
                </div>

                <button class="button button-dark" type="submit">Lưu thay đổi</button>
            </form>
        </section>

        <section class="surface-card-cream">
            <h2 class="surface-title">Đổi mật khẩu</h2>
            <form method="POST" action="{{ route('profile.password') }}" novalidate>
                @csrf
                @method('PUT')

                <div class="field-group">
                    <label class="field-label" for="current_password">Mật khẩu hiện tại <span class="field-required">*</span></label>
                    <input class="field-control" id="current_password" name="current_password" type="password" required autocomplete="current-password">
                    @error('current_password')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="new_password">Mật khẩu mới <span class="field-required">*</span></label>
                    <input class="field-control" id="new_password" name="password" type="password" required autocomplete="new-password" placeholder="Tối thiểu 8 ký tự">
                    @error('password')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="new_password_confirmation">Xác nhận mật khẩu mới <span class="field-required">*</span></label>
                    <input class="field-control" id="new_password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
                </div>

                <button class="button button-dark w-100" type="submit">Cập nhật mật khẩu</button>
            </form>

            @if($user->isBuyer())
                <div class="mt-4 pt-3" style="border-top: 1px solid var(--line);">
                    <a class="under-link" href="{{ route('orders.index') }}">Xem đơn hàng của tôi →</a>
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
