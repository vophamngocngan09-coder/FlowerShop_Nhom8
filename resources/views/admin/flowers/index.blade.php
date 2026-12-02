@extends('admin.layout')

@section('admin-title', 'Quản lý sản phẩm & Tồn kho')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Sản phẩm & Kho hàng</div>
            <h1 class="admin-page-title">Quản lý sản phẩm</h1>
            <p class="admin-page-subtitle">Thêm, sửa, ẩn/mở bán sản phẩm hoa và điều chỉnh số lượng tồn kho.</p>
        </div>
        <a href="{{ route('admin.flowers.create') }}" class="btn admin-btn-primary">+ Thêm sản phẩm</a>
    </div>

    <form method="GET" action="{{ route('admin.flowers.index') }}" class="admin-filter-card">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label" for="search">Tìm theo tên hoa</label>
                <input id="search" type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nhập tên sản phẩm...">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="category_id">Danh mục</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">Tất cả danh mục</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="status">Kinh doanh</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="{{ \App\Models\Flower::STATUS_ACTIVE }}" @selected(request('status') === \App\Models\Flower::STATUS_ACTIVE)>Đang bán</option>
                    <option value="{{ \App\Models\Flower::STATUS_INACTIVE }}" @selected(request('status') === \App\Models\Flower::STATUS_INACTIVE)>Ngừng bán</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label" for="stock_status">Tồn kho</label>
                <select id="stock_status" name="stock_status" class="form-select">
                    <option value="">Tất cả</option>
                    <option value="in_stock" @selected(request('stock_status') === 'in_stock')>Còn hàng</option>
                    <option value="low_stock" @selected(request('stock_status') === 'low_stock')>Sắp hết (≤ 5)</option>
                    <option value="out_of_stock" @selected(request('stock_status') === 'out_of_stock')>Hết hàng (0)</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn admin-btn-primary flex-grow-1">Lọc</button>
                <a href="{{ route('admin.flowers.index') }}" class="btn btn-outline-secondary">Xóa</a>
            </div>
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table admin-table admin-flowers-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá bán</th>
                        <th>Tồn kho</th>
                        <th>Trạng thái</th>
                        <th class="text-end admin-actions-cell">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($flowers as $flower)
                        @php
                            $imageUrl = $flower->image_path
                                ? (\Illuminate\Support\Str::startsWith($flower->image_path, ['http://', 'https://'])
                                    ? $flower->image_path
                                    : \Illuminate\Support\Facades\Storage::disk('public')->url($flower->image_path))
                                : null;
                            $hasOrders = in_array($flower->id, $flowerIdsWithOrders, true);
                        @endphp
                        <tr>
                            <td class="admin-product-cell">
                                <div class="d-flex align-items-center gap-3">
                                    @if($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="{{ $flower->name }}" class="admin-thumb" onerror="this.style.display='none'">
                                    @else
                                        <span class="admin-thumb-placeholder">✿</span>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $flower->name }}</div>
                                        <small class="text-muted">ID #{{ $flower->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="admin-name-cell">
                                {{ $flower->category?->name ?? 'Chưa phân loại' }}
                                @if($flower->category && $flower->category->status !== \App\Models\Category::STATUS_ACTIVE)
                                    <div><small class="text-danger">(Danh mục đang ẩn)</small></div>
                                @endif
                            </td>
                            <td class="fw-semibold admin-currency">{{ number_format((float) $flower->price, 0, ',', '.') }} đ</td>
                            <td>
                                <form method="POST" action="{{ route('admin.flowers.stock', $flower) }}" class="admin-stock-form">
                                    @csrf
                                    @method('PATCH')
                                    <input
                                        type="number"
                                        name="stock"
                                        min="0"
                                        step="1"
                                        value="{{ $flower->stock }}"
                                        class="form-control form-control-sm admin-stock-input"
                                        aria-label="Tồn kho {{ $flower->name }}"
                                        required
                                    >
                                    <button type="submit" class="btn btn-outline-primary admin-action-btn">Lưu</button>
                                </form>
                            </td>
                            <td>
                                @if($flower->status === \App\Models\Flower::STATUS_ACTIVE)
                                    <span class="admin-badge admin-badge-active">Đang bán</span>
                                @else
                                    <span class="admin-badge admin-badge-inactive">Ngừng bán</span>
                                @endif
                            </td>
                            <td class="text-end admin-actions-cell">
                                <div class="admin-action-group">
                                    <a href="{{ route('admin.flowers.show', $flower) }}" class="btn btn-outline-secondary admin-action-btn">Xem</a>
                                    <a href="{{ route('admin.flowers.edit', $flower) }}" class="btn btn-outline-secondary admin-action-btn">Sửa</a>
                                    <form method="POST" action="{{ route('admin.flowers.toggle-status', $flower) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn {{ $flower->status === \App\Models\Flower::STATUS_ACTIVE ? 'btn-outline-warning' : 'btn-outline-success' }} admin-action-btn">
                                            {{ $flower->status === \App\Models\Flower::STATUS_ACTIVE ? 'Ngừng bán' : 'Mở bán' }}
                                        </button>
                                    </form>
                                    @if(! $hasOrders)
                                        <form method="POST" action="{{ route('admin.flowers.destroy', $flower) }}" onsubmit="return confirm('Xác nhận xóa sản phẩm này?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger admin-action-btn">Xóa</button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-outline-secondary admin-action-btn" disabled title="Sản phẩm đã phát sinh đơn hàng, không thể xóa">Xóa</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Không có sản phẩm nào phù hợp.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($flowers->hasPages())
            <div class="p-3 border-top">
                {{ $flowers->links() }}
            </div>
        @endif
    </div>
@endsection
