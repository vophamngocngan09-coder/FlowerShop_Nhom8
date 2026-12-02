@extends('admin.layout')

@section('admin-title', 'Quản lý tài khoản & Nhân viên')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Tài khoản & Phân quyền</div>
            <h1 class="admin-page-title">Quản lý tài khoản & Nhân viên</h1>
            <p class="admin-page-subtitle">Tìm kiếm, khóa/mở khóa tài khoản, tạo tài khoản nhân viên và gán vai trò.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn admin-btn-primary">+ Tạo tài khoản / Nhân viên</a>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="admin-filter-card">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="search">Tìm kiếm</label>
                <input id="search" type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Tên, email, số điện thoại...">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="role">Vai trò</label>
                <select id="role" name="role" class="form-select">
                    <option value="">Tất cả vai trò</option>
                    <option value="{{ \App\Models\User::ROLE_BUYER }}" @selected(request('role') === \App\Models\User::ROLE_BUYER)>Người mua (buyer)</option>
                    <option value="{{ \App\Models\User::ROLE_EMPLOYEE }}" @selected(request('role') === \App\Models\User::ROLE_EMPLOYEE)>Nhân viên (employee)</option>
                    <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(request('role') === \App\Models\User::ROLE_ADMIN)>Quản trị viên (admin)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="status">Trạng thái</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="{{ \App\Models\User::STATUS_ACTIVE }}" @selected(request('status') === \App\Models\User::STATUS_ACTIVE)>Hoạt động</option>
                    <option value="{{ \App\Models\User::STATUS_LOCKED }}" @selected(request('status') === \App\Models\User::STATUS_LOCKED)>Đã khóa</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn admin-btn-primary flex-grow-1">Lọc</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Xóa</a>
            </div>
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table admin-table admin-users-table">
                <thead>
                    <tr>
                        <th>Tài khoản</th>
                        <th>Liên hệ</th>
                        <th>Vai trò</th>
                        <th>Trạng thái</th>
                        <th class="text-end admin-actions-cell">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $account)
                        <tr>
                            <td class="admin-name-cell">
                                <div class="fw-semibold">
                                    {{ $account->name }}
                                    @if(auth()->id() === $account->id)
                                        <span class="badge bg-light text-dark border ms-1">Bạn</span>
                                    @endif
                                </div>
                                <small class="text-muted">{{ $account->email }}</small>
                            </td>
                            <td>
                                <div>{{ $account->phone ?: 'Chưa cập nhật SĐT' }}</div>
                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($account->address ?? '', 40) }}</small>
                            </td>
                            <td>
                                @php
                                    $roleBadgeClass = match($account->role) {
                                        \App\Models\User::ROLE_ADMIN => 'admin-badge-role-admin',
                                        \App\Models\User::ROLE_EMPLOYEE => 'admin-badge-role-employee',
                                        default => 'admin-badge-role-buyer',
                                    };
                                @endphp
                                <span class="admin-badge {{ $roleBadgeClass }}">{{ $account->roleLabel() }}</span>
                            </td>
                            <td>
                                @if($account->isActive())
                                    <span class="admin-badge admin-badge-active">Hoạt động</span>
                                @else
                                    <span class="admin-badge admin-badge-locked">Đã khóa</span>
                                @endif
                            </td>
                            <td class="text-end admin-actions-cell">
                                <div class="admin-action-group">
                                    <a href="{{ route('admin.users.edit', $account) }}" class="btn btn-outline-secondary admin-action-btn">Sửa / Phân quyền</a>
                                    @if(auth()->id() !== $account->id)
                                        <form method="POST" action="{{ route('admin.users.toggle-status', $account) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn {{ $account->isActive() ? 'btn-outline-danger' : 'btn-outline-success' }} admin-action-btn">
                                                {{ $account->isActive() ? 'Khóa' : 'Mở khóa' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Không tìm thấy tài khoản nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="p-3 border-top">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
