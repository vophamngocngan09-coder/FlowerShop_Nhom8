@extends('admin.layout')

@section('admin-title', 'Tổng quan')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Bảng điều khiển</div>
            <h1 class="admin-page-title">Tổng quan hệ thống</h1>
            <p class="admin-page-subtitle">Theo dõi nhanh đơn hàng, sản phẩm, tồn kho và tài khoản trong FlowerShop.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.flowers.create') }}" class="btn admin-btn-primary">+ Thêm sản phẩm</a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-outline-secondary">+ Tạo nhân viên</a>
        </div>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat-card">
            <div class="admin-stat-label">Tổng đơn hàng</div>
            <div class="admin-stat-value">{{ number_format($stats['total_orders']) }}</div>
            <div class="admin-stat-meta">Đơn mới chờ xác nhận: <strong>{{ number_format($stats['pending_orders']) }}</strong></div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-label">Doanh thu hoàn thành</div>
            <div class="admin-stat-value">{{ number_format($stats['completed_revenue'], 0, ',', '.') }} đ</div>
            <div class="admin-stat-meta">Đơn đã hoàn thành: <strong>{{ number_format($stats['completed_orders']) }}</strong></div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-label">Sản phẩm đang bán</div>
            <div class="admin-stat-value">{{ number_format($stats['active_flowers']) }} / {{ number_format($stats['total_flowers']) }}</div>
            <div class="admin-stat-meta">Hết hàng: <strong>{{ number_format($stats['out_of_stock_flowers']) }}</strong> · Danh mục mở: <strong>{{ number_format($stats['active_categories']) }}/{{ number_format($stats['total_categories']) }}</strong></div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-label">Tài khoản hệ thống</div>
            <div class="admin-stat-value">{{ number_format($stats['total_users']) }}</div>
            <div class="admin-stat-meta">Nhân viên: <strong>{{ number_format($stats['employee_count']) }}</strong> · Người mua: <strong>{{ number_format($stats['buyer_count']) }}</strong></div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2>Đơn hàng mới nhất</h2>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">Xem tất cả</a>
                </div>
                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách nhận</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td><strong>{{ $order->order_code }}</strong></td>
                                    <td>{{ $order->recipient_name }}</td>
                                    <td>{{ number_format((float) $order->total, 0, ',', '.') }} đ</td>
                                    <td><span class="badge bg-light text-dark border">{{ $order->statusLabel() }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">Chi tiết</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Chưa có đơn hàng nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2>Cảnh báo tồn kho thấp</h2>
                    <a href="{{ route('admin.flowers.index') }}" class="btn btn-sm btn-outline-secondary">Quản lý kho</a>
                </div>
                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Tồn kho</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockFlowers as $flower)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $flower->name }}</div>
                                        <small class="text-muted">{{ $flower->category?->name ?? 'Không danh mục' }}</small>
                                    </td>
                                    <td>
                                        @if($flower->stock <= 0)
                                            <span class="admin-badge admin-badge-locked">Hết hàng (0)</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-dark border">Còn {{ $flower->stock }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.flowers.edit', $flower) }}" class="btn btn-sm btn-outline-secondary">Cập nhật</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">Tất cả sản phẩm đều còn đủ hàng.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
