@extends('admin.layout')

@section('admin-title', 'Quản lý danh mục')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Danh mục sản phẩm</div>
            <h1 class="admin-page-title">Quản lý danh mục</h1>
            <p class="admin-page-subtitle">Thêm, chỉnh sửa, ẩn hoặc hiển thị lại các danh mục hoa.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn admin-btn-primary">+ Thêm danh mục</a>
    </div>

    <form method="GET" action="{{ route('admin.categories.index') }}" class="admin-filter-card">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label" for="search">Tìm theo tên danh mục</label>
                <input id="search" type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nhập tên danh mục...">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="status">Trạng thái</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="{{ \App\Models\Category::STATUS_ACTIVE }}" @selected(request('status') === \App\Models\Category::STATUS_ACTIVE)>Đang hiển thị</option>
                    <option value="{{ \App\Models\Category::STATUS_INACTIVE }}" @selected(request('status') === \App\Models\Category::STATUS_INACTIVE)>Đang ẩn</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn admin-btn-primary flex-grow-1">Lọc</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
            </div>
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên danh mục</th>
                        <th>Số sản phẩm</th>
                        <th>Trạng thái</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>#{{ $category->id }}</td>
                            <td>
                                <div class="fw-semibold">{{ $category->name }}</div>
                                @if($category->description)
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($category->description, 70) }}</small>
                                @endif
                            </td>
                            <td>{{ $category->flowers_count }}</td>
                            <td>
                                @if($category->status === \App\Models\Category::STATUS_ACTIVE)
                                    <span class="admin-badge admin-badge-active">Hiển thị</span>
                                @else
                                    <span class="admin-badge admin-badge-inactive">Đang ẩn</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
                                    <form method="POST" action="{{ route('admin.categories.toggle-status', $category) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $category->status === \App\Models\Category::STATUS_ACTIVE ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                            {{ $category->status === \App\Models\Category::STATUS_ACTIVE ? 'Ẩn' : 'Hiển thị' }}
                                        </button>
                                    </form>
                                    @if($category->flowers_count === 0)
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Xác nhận xóa danh mục này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Chưa có danh mục nào phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="p-3 border-top">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
