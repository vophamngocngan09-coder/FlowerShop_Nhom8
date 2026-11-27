@extends('catalog.layout')

@section('title', 'Đơn hàng của tôi | FlowerShop')

@section('content')
<div class="container page-shell">
    <div class="breadcrumb">
        <a href="{{ route('catalog.home') }}">Trang chủ</a>
        <span>/</span>
        <span>Đơn hàng của tôi</span>
    </div>

    <div class="page-header">
        <span class="kicker">LỊCH SỬ MUA HÀNG</span>
        <h1>Đơn hàng của tôi</h1>
        <p>Theo dõi tiến độ xử lý các đơn hàng đã đặt từ tài khoản của bạn.</p>
    </div>

    <div class="order-filter-tabs" role="navigation" aria-label="Lọc theo trạng thái đơn hàng">
        <a class="filter-tab {{ $activeStatus === null ? 'is-active' : '' }}" href="{{ route('orders.index') }}">Tất cả</a>
        @foreach($statuses as $code => $label)
            <a class="filter-tab {{ $activeStatus === $code ? 'is-active' : '' }}" href="{{ route('orders.index', ['status' => $code]) }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if($orders->isEmpty())
        <div class="empty-state">
            <span>✿</span>
            <h3>Bạn chưa có đơn hàng nào</h3>
            <p>
                @if($activeStatus)
                    Không tìm thấy đơn hàng nào ở trạng thái "{{ $statuses[$activeStatus] ?? $activeStatus }}".
                @else
                    Hãy chọn những mẫu hoa yêu thích để tạo đơn hàng đầu tiên của bạn.
                @endif
            </p>
            <a class="button button-dark" href="{{ route('catalog.index') }}">Xem bộ sưu tập hoa →</a>
        </div>
    @else
        <div class="order-table-wrap">
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày đặt</th>
                        <th>Số lượng mẫu</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_code }}</strong></td>
                            <td>{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                            <td>{{ $order->items_count }} sản phẩm</td>
                            <td><strong>{{ number_format((float) $order->total, 0, ',', '.') }} đ</strong></td>
                            <td>
                                <span class="badge-status {{ $order->statusBadgeClass() }}">
                                    {{ $order->statusLabel() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a class="btn-soft" href="{{ route('orders.show', $order) }}">Xem chi tiết</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $orders->links() }}
        </div>
    @endif
</div>
@endsection
