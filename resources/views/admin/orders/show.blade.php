@extends('admin.layout')

@section('admin-title', 'Chi tiết đơn hàng ' . $order->order_code)

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-eyebrow">Chi tiết đơn hàng</div>
            <h1 class="admin-page-title">{{ $order->order_code }}</h1>
            <p class="admin-page-subtitle">Ngày đặt: {{ $order->created_at?->format('d/m/Y H:i') }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Quay lại</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2>Sản phẩm trong đơn</h2>
                    <span class="badge bg-light text-dark border">{{ $order->statusLabel() }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table admin-table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Đơn giá</th>
                                <th>Số lượng</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->flower_name }}</td>
                                    <td class="admin-currency">{{ number_format((float) $item->unit_price, 0, ',', '.') }} đ</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end admin-currency">{{ number_format((float) $item->subtotal, 0, ',', '.') }} đ</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Tổng cộng:</th>
                                <th class="text-end text-danger admin-currency">{{ number_format((float) $order->total, 0, ',', '.') }} đ</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-header">
                    <h2>Thông tin giao nhận</h2>
                </div>
                <div class="admin-card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted">Tài khoản đặt</dt>
                        <dd class="col-sm-8">{{ $order->user?->name }} ({{ $order->user?->email }})</dd>

                        <dt class="col-sm-4 text-muted">Người nhận</dt>
                        <dd class="col-sm-8">{{ $order->recipient_name }}</dd>

                        <dt class="col-sm-4 text-muted">Số điện thoại</dt>
                        <dd class="col-sm-8">{{ $order->phone }}</dd>

                        <dt class="col-sm-4 text-muted">Địa chỉ</dt>
                        <dd class="col-sm-8">{{ $order->address }}</dd>

                        <dt class="col-sm-4 text-muted">Ghi chú</dt>
                        <dd class="col-sm-8">{{ $order->note ?: 'Không có' }}</dd>

                        @if($order->status === \App\Models\Order::STATUS_CANCELLED)
                            <dt class="col-sm-4 text-muted">Lý do hủy</dt>
                            <dd class="col-sm-8 text-danger">{{ $order->cancel_reason }}</dd>

                            <dt class="col-sm-4 text-muted">Người hủy</dt>
                            <dd class="col-sm-8">{{ $order->cancelledBy?->name ?? 'Hệ thống' }} ({{ $order->cancelled_at?->format('d/m/Y H:i') }})</dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2>Hỗ trợ xử lý đơn</h2>
                </div>
                <div class="admin-card-body">
                    <p class="small text-muted">Trạng thái hiện tại: <strong>{{ $order->statusLabel() }}</strong></p>

                    @if($nextStatus)
                        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mb-3">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $nextStatus }}">
                            <button type="submit" class="btn admin-btn-primary w-100">
                                Chuyển sang: {{ \App\Models\Order::STATUS_LABELS[$nextStatus] ?? $nextStatus }}
                            </button>
                        </form>
                    @else
                        <div class="alert alert-secondary small mb-3">
                            Đơn hàng đã ở trạng thái kết thúc, không thể chuyển tiếp.
                        </div>
                    @endif

                    @if(in_array($order->status, [\App\Models\Order::STATUS_PENDING, \App\Models\Order::STATUS_CONFIRMED], true))
                        <hr>
                        <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" onsubmit="return confirm('Xác nhận hủy đơn hàng và hoàn tồn kho?');">
                            @csrf
                            @method('PATCH')
                            <div class="mb-2">
                                <label class="form-label" for="cancel_reason">Lý do hủy đơn <span class="text-danger">*</span></label>
                                <textarea id="cancel_reason" name="cancel_reason" rows="3" class="form-control @error('cancel_reason') is-invalid @enderror" required placeholder="Nhập lý do hủy đơn...">{{ old('cancel_reason') }}</textarea>
                                @error('cancel_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-outline-danger w-100">Hủy đơn hàng</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
