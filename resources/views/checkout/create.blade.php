@extends('catalog.layout')

@section('title', 'Xác nhận đặt hàng | FlowerShop')

@section('content')
<div class="container page-shell">
    <div class="breadcrumb">
        <a href="{{ route('catalog.home') }}">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('cart.index') }}">Giỏ hàng</a>
        <span>/</span>
        <span>Xác nhận đặt hàng</span>
    </div>

    <div class="page-header">
        <span class="kicker">HOÀN TẤT ĐƠN HOA</span>
        <h1>Xác nhận đặt hàng</h1>
        <p>Vui lòng kiểm tra thông tin người nhận và danh sách sản phẩm trước khi xác nhận.</p>
    </div>

    <div class="checkout-grid">
        <section class="surface-card">
            <h2 class="surface-title">Thông tin nhận hàng</h2>

            <form method="POST" action="{{ route('checkout.store') }}" novalidate>
                @csrf

                <div class="field-group">
                    <label class="field-label" for="recipient_name">Tên người nhận <span class="field-required">*</span></label>
                    <input class="field-control" id="recipient_name" name="recipient_name" type="text" value="{{ old('recipient_name', $user->name) }}" required placeholder="Họ và tên người nhận hoa">
                    @error('recipient_name')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="phone">Số điện thoại <span class="field-required">*</span></label>
                    <input class="field-control" id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" required placeholder="Ví dụ: 0901234567">
                    @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="address">Địa chỉ giao hoa <span class="field-required">*</span></label>
                    <input class="field-control" id="address" name="address" type="text" value="{{ old('address', $user->address) }}" required placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành">
                    @error('address')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="note">Ghi chú (thiệp chúc mừng, thời gian giao...)</label>
                    <textarea class="field-control" id="note" name="note" placeholder="Lời nhắn gửi kèm bó hoa hoặc lưu ý cho nhân viên giao hàng">{{ old('note') }}</textarea>
                    @error('note')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="field-group">
                    <label class="field-label">Hình thức thanh toán</label>
                    <input class="field-control" type="text" value="Thanh toán khi nhận hàng (COD)" disabled>
                </div>

                <div class="d-flex flex-wrap gap-3 align-items-center mt-3">
                    <button class="button button-dark" type="submit">Xác nhận đặt hàng</button>
                    <a class="under-link" href="{{ route('cart.index') }}">← Quay lại giỏ hàng</a>
                </div>
            </form>
        </section>

        <aside class="surface-card-cream">
            <h2 class="surface-title">Đơn hàng của bạn</h2>

            @foreach($summary['items'] as $item)
                <div class="summary-row">
                    <div>
                        <strong>{{ $item['name'] }}</strong>
                        <div style="font-size: 11px; color: var(--muted);">
                            {{ number_format($item['unit_price'], 0, ',', '.') }} đ × {{ $item['quantity'] }}
                        </div>
                    </div>
                    <strong>{{ number_format($item['subtotal'], 0, ',', '.') }} đ</strong>
                </div>
            @endforeach

            <div class="summary-row is-total">
                <span>Tổng tiền</span>
                <strong>{{ number_format($summary['total'], 0, ',', '.') }} đ</strong>
            </div>

            <p class="field-help mt-2 mb-0">
                Đơn giá được lưu cố định tại thời điểm xác nhận đặt hàng. Tồn kho sẽ được giữ ngay khi đơn hàng được tạo thành công.
            </p>
        </aside>
    </div>
</div>
@endsection
