@extends('admin.layout')

@section('admin-title', 'Quản lý đơn hàng toàn hệ thống')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Đơn hàng</div>
            <h1 class="admin-page-title">Tra cứu đơn hàng toàn hệ thống</h1>
            <p class="admin-page-subtitle">Theo dõi toàn bộ đơn hàng và hỗ trợ xử lý trạng thái khi cần thiết.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="admin-filter-card">
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label" for="search">Tìm kiếm</label>
                <input id="search" type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Mã đơn, người nhận, SĐT, email khách...">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="status">Trạng thái</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ \App\Models\Order::STATUS_LABELS[$status] ?? $status }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn admin-btn-primary flex-grow-1">Tìm kiếm</button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
            </div>
        </div>
    </form>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="table admin-table admin-orders-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách đặt</th>
                        <th>Người nhận</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th class="text-end admin-actions-cell">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><span class="admin-order-code">{{ $order->order_code }}</span></td>
                            <td class="admin-name-cell">
                                <div class="fw-medium">{{ $order->user?->name ?? 'Khách hàng' }}</div>
                                <small class="text-muted">{{ $order->user?->email }}</small>
                            </td>
                            <td class="admin-name-cell">
                                <div class="fw-medium">{{ $order->recipient_name }}</div>
                                <small class="text-muted text-nowrap">{{ $order->phone }}</small>
                            </td>
                            <td class="fw-semibold admin-currency">{{ number_format((float) $order->total, 0, ',', '.') }} đ</td>
                            <td>
                                <span class="badge bg-light text-dark border text-nowrap">{{ $order->statusLabel() }}</span>
                            </td>
                            <td class="admin-date-cell">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-end admin-actions-cell">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-secondary admin-action-btn">Chi tiết</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Không tìm thấy đơn hàng nào.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="p-3 border-top">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
