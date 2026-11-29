@extends('admin.layout')

@section('admin-title', 'Chỉnh sửa tài khoản')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Tài khoản & Phân quyền</div>
            <h1 class="admin-page-title">Chỉnh sửa: {{ $user->name }}</h1>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <div class="admin-card">
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="name">Họ và tên <span class="text-danger">*</span></label>
                        <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                        <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="phone">Số điện thoại</label>
                        <input id="phone" type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="address">Địa chỉ</label>
                        <input id="address" type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $user->address) }}">
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="role">Vai trò <span class="text-danger">*</span></label>
                        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="{{ \App\Models\User::ROLE_BUYER }}" @selected(old('role', $user->role) === \App\Models\User::ROLE_BUYER)>Người mua (buyer)</option>
                            <option value="{{ \App\Models\User::ROLE_EMPLOYEE }}" @selected(old('role', $user->role) === \App\Models\User::ROLE_EMPLOYEE)>Nhân viên (employee)</option>
                            <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(old('role', $user->role) === \App\Models\User::ROLE_ADMIN)>Quản trị viên (admin)</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="status">Trạng thái <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="{{ \App\Models\User::STATUS_ACTIVE }}" @selected(old('status', $user->status) === \App\Models\User::STATUS_ACTIVE)>Hoạt động</option>
                            <option value="{{ \App\Models\User::STATUS_LOCKED }}" @selected(old('status', $user->status) === \App\Models\User::STATUS_LOCKED)>Khóa</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="password">Mật khẩu mới (bỏ trống nếu không đổi)</label>
                        <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="password_confirmation">Xác nhận mật khẩu mới</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn admin-btn-primary">Cập nhật tài khoản</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
@endsection
