@extends('catalog.layout')

@section('title', 'Đơn hàng '.$order->order_code.' | FlowerShop')

@section('content')
<div class="container page-shell">
    <div class="breadcrumb">
        <a href="{{ route('catalog.home') }}">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('orders.index') }}">Đơn hàng của tôi</a>
        <span>/</span>
        <span>{{ $order->order_code }}</span>
    </div>

    <div class="page-header d-flex justify-content-between align-items-end flex-wrap gap-3">
        <div>
            <span class="kicker">CHI TIẾT ĐƠN HÀNG</span>
            <h1>Đơn hàng {{ $order->order_code }}</h1>
            <p>Đặt lúc {{ $order->created_at?->format('d/m/Y H:i') }}</p>
        </div>

        <span class="badge-status {{ $order->statusBadgeClass() }}" style="font-size: 13px; padding: 7px 14px;">
            {{ $order->statusLabel() }}
        </span>
    </div>

    <div class="order-detail-grid">
        <section class="surface-card">
            <h2 class="surface-title">Sản phẩm đã đặt</h2>

            <div class="order-table-wrap">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Đơn giá lúc mua</th>
                            <th>SL</th>
                            <th class="text-end">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item->flower_name }}</strong>
                                    @if($item->flower && $item->flower->status === \App\Models\Flower::STATUS_ACTIVE)
                                        <div>
                                            <a class="field-help" href="{{ route('catalog.show', $item->flower_id) }}" style="text-decoration: underline;">
                                                Xem sản phẩm
                                            </a>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ number_format((float) $item->unit_price, 0, ',', '.') }} đ</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-end"><strong>{{ number_format((float) $item->subtotal, 0, ',', '.') }} đ</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="summary-row is-total mt-2">
                <span>Tổng cộng</span>
                <strong>{{ number_format((float) $order->total, 0, ',', '.') }} đ</strong>
            </div>
        </section>

        <aside class="d-flex flex-column gap-4">
            <div class="surface-card-cream">
                <h2 class="surface-title">Thông tin nhận hàng</h2>
                <ul class="info-list">
                    <li><span>Người nhận</span><strong>{{ $order->recipient_name }}</strong></li>
                    <li><span>Số điện thoại</span><strong>{{ $order->phone }}</strong></li>
                    <li><span>Địa chỉ</span><strong>{{ $order->address }}</strong></li>
                    <li><span>Ghi chú</span><strong>{{ $order->note ?: 'Không có' }}</strong></li>
                    <li><span>Thanh toán</span><strong>Thanh toán khi nhận hàng (COD)</strong></li>
                    @if($order->status === \App\Models\Order::STATUS_CANCELLED)
                        <li><span>Thời điểm hủy</span><strong>{{ $order->cancelled_at?->format('d/m/Y H:i') }}</strong></li>
                        <li><span>Lý do hủy</span><strong>{{ $order->cancel_reason ?: 'Không ghi rõ' }}</strong></li>
                    @endif
                </ul>
            </div>

            <div class="surface-card">
                <h2 class="surface-title">Thao tác đơn hàng</h2>

                @if($order->canBeCancelledByBuyer())
                    <p style="font-size: 12px; color: var(--muted);">
                        Đơn hàng đang ở trạng thái <strong>Chờ xác nhận</strong>. Bạn có thể hủy đơn trực tuyến nếu đổi ý; tồn kho sản phẩm sẽ được hoàn lại ngay.
                    </p>
                    <form method="POST" action="{{ route('orders.cancel', $order) }}">
                        @csrf
                        <div class="field-group">
                            <label class="field-label" for="cancel_reason">Lý do hủy (không bắt buộc)</label>
                            <textarea class="field-control" id="cancel_reason" name="cancel_reason" placeholder="Ví dụ: Thay đổi mẫu hoa hoặc địa chỉ nhận">{{ old('cancel_reason') }}</textarea>
                            @error('cancel_reason')<p class="field-error">{{ $message }}</p>@enderror
                        </div>
                        <button class="button button-outline w-100" type="submit" style="border-color: #b86463; color: #9d3838;">
                            Hủy đơn hàng
                        </button>
                    </form>
                @elseif($order->status === \App\Models\Order::STATUS_CANCELLED)
                    <p class="mb-0" style="font-size: 12px; color: var(--muted);">
                        Đơn hàng này đã được hủy.
                    </p>
                @else
                    <p class="mb-0" style="font-size: 12px; color: var(--muted);">
                        Đơn hàng đang ở trạng thái <strong>{{ $order->statusLabel() }}</strong> nên không thể tự hủy trực tuyến. Vui lòng liên hệ cửa hàng để được hỗ trợ.
                    </p>
                @endif

                <div class="mt-3 pt-3" style="border-top: 1px solid var(--line);">
                    <a class="under-link" href="{{ route('orders.index') }}">← Quay lại danh sách đơn hàng</a>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
